<?php
/**
 * The shopper's language as chosen by a WPML-compatible multilingual plugin.
 *
 * @package CartPops
 */

declare( strict_types=1 );

namespace CartPops\I18n;

use CartPops\Admin\SettingsRepository;

/**
 * Keeps CartPops REST requests in the language of the page that sent them.
 *
 * WPML and Polylang (through its WPML-compatible API) know the language of a
 * storefront page, but answer a REST request in the default language unless
 * the request names one. The drawer sends the page language as `lang`, and
 * this class switches the plugin language and the WordPress locale before a
 * CartPops route builds products, labels and messages.
 */
final class StorefrontLanguage {

	/** Query parameter WPML and Polylang both read the request language from. */
	public const QUERY_PARAM = 'lang';

	private const ROUTE_PREFIX = '/cartpops/v1/';

	/** Woo scripts whose AJAX responses carry CartPops' cart fragment. */
	private const WOO_CART_SCRIPTS = array( 'wc-cart-fragments', 'wc-add-to-cart' );

	/** Language codes are short slugs such as `de`, `pt-br` or `zh-hans`. */
	private const CODE_PATTERN = '/^[a-z0-9][a-z0-9_-]{0,31}$/iD';

	/**
	 * Settings to read again once the language is switched.
	 *
	 * @var SettingsRepository|null
	 */
	private static ?SettingsRepository $settings = null;

	/**
	 * Reloads CartPops' own translations once the language is switched.
	 *
	 * @var \Closure|null
	 */
	private static ?\Closure $reload_translations = null;

	/**
	 * Hook the REST language switch after Polylang reads the request language.
	 *
	 * @param SettingsRepository $settings            Shared settings, which Polylang and
	 *                                                WPML translate for the current language.
	 * @param \Closure|null      $reload_translations Reloads the CartPops text domain.
	 */
	public static function register( SettingsRepository $settings, ?\Closure $reload_translations = null ): void {
		self::$settings            = $settings;
		self::$reload_translations = $reload_translations;
		add_filter( 'rest_pre_dispatch', array( self::class, 'apply_to_rest_request' ), 11, 3 );
	}

	/**
	 * The current storefront language code, or '' without a multilingual plugin.
	 */
	public static function current(): string {
		return self::canonical_code( apply_filters( 'wpml_current_language', null ) ) ?? '';
	}

	/**
	 * The language to pass as a `lang` product query argument, or ''.
	 *
	 * Polylang filters a query by its `lang` taxonomy query variable, which
	 * WooCommerce product queries pass through. WPML filters queries by the
	 * language set with `wpml_switch_language` and documents no `lang` query
	 * argument except `all`, so CartPops leaves WPML queries to WPML.
	 */
	public static function query_language(): string {
		if ( ! function_exists( 'pll_languages_list' ) || ! is_array( pll_languages_list( array( 'fields' => 'slug' ) ) ) ) {
			return '';
		}
		return self::current();
	}

	/**
	 * Switch language and locale for a CartPops REST request that names one.
	 *
	 * @param mixed $result  Short-circuit response so far.
	 * @param mixed $server  REST server.
	 * @param mixed $request REST request.
	 * @return mixed The unchanged short-circuit response.
	 */
	public static function apply_to_rest_request( mixed $result, mixed $server, mixed $request ): mixed {
		unset( $server );
		if ( null !== $result || ! $request instanceof \WP_REST_Request ) {
			return $result;
		}

		$route = $request->get_route();
		if ( ! is_string( $route ) || ! str_starts_with( $route, self::ROUTE_PREFIX ) ) {
			return $result;
		}

		self::apply_language( $request->get_param( self::QUERY_PARAM ) );

		return $result;
	}

	/**
	 * Switch the multilingual plugin language and the locale to an active language.
	 *
	 * @param mixed $code Requested language code.
	 * @return bool Whether the language was applied.
	 */
	public static function apply_language( mixed $code ): bool {
		$code = self::canonical_code( $code );
		if ( null === $code ) {
			return false;
		}

		$locale = self::active_locales()[ $code ] ?? null;
		if ( null === $locale ) {
			return false;
		}

		do_action( 'wpml_switch_language', $code );
		if ( determine_locale() !== $locale ) {
			switch_to_locale( $locale );
		}
		// Texts loaded earlier in this request are in the default language: the
		// CartPops text domain can stay loaded in the old locale, and settings
		// are translated by the multilingual plugin when read.
		if ( null !== self::$reload_translations ) {
			( self::$reload_translations )();
		}
		self::$settings?->forget_loaded_settings();

		return true;
	}

	/**
	 * Add the current language to a URL CartPops requests from the page.
	 *
	 * @param string $url URL without a language parameter.
	 */
	public static function with_language_param( string $url ): string {
		$code = self::current();
		if ( '' === $code ) {
			return $url;
		}

		$query = wp_parse_url( $url, PHP_URL_QUERY );
		$args  = array();
		if ( is_string( $query ) ) {
			parse_str( $query, $args );
		}
		if ( array_key_exists( self::QUERY_PARAM, $args ) ) {
			return $url;
		}

		return $url . ( is_string( $query ) ? '&' : '?' ) . self::QUERY_PARAM . '=' . rawurlencode( $code );
	}

	/**
	 * Add the current language to WooCommerce's own cart AJAX requests.
	 *
	 * Woo's fragments refresh and its classic AJAX add and remove return the
	 * CartPops cart lines, but carry no language, so Polylang and WPML would
	 * build those lines in the default language.
	 *
	 * @param mixed $params Woo script data.
	 * @param mixed $handle Script handle.
	 * @return mixed The script data, with `lang` on its AJAX URL when it applies.
	 */
	public static function with_language_in_woo_script_data( mixed $params, mixed $handle ): mixed {
		if (
			! in_array( $handle, self::WOO_CART_SCRIPTS, true )
			|| ! is_array( $params )
			|| ! is_string( $params['wc_ajax_url'] ?? null )
		) {
			return $params;
		}

		$params['wc_ajax_url'] = self::with_language_param( $params['wc_ajax_url'] );
		return $params;
	}

	/**
	 * Active language codes mapped to their WordPress locales.
	 *
	 * @return array<string, string>
	 */
	private static function active_locales(): array {
		$locales = array();

		// Polylang's WPML-compatible language list carries no locale.
		if ( function_exists( 'pll_languages_list' ) ) {
			$codes       = pll_languages_list( array( 'fields' => 'slug' ) );
			$pll_locales = pll_languages_list( array( 'fields' => 'locale' ) );
			if ( is_array( $codes ) && is_array( $pll_locales ) && count( $codes ) === count( $pll_locales ) ) {
				foreach ( array_combine( array_values( $codes ), array_values( $pll_locales ) ) as $code => $locale ) {
					self::add_locale( $locales, $code, $locale );
				}
				return $locales;
			}
		}

		$languages = apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0 ) );
		if ( is_array( $languages ) ) {
			foreach ( $languages as $code => $language ) {
				self::add_locale( $locales, $code, is_array( $language ) ? ( $language['default_locale'] ?? null ) : null );
			}
		}

		return $locales;
	}

	/**
	 * Record one valid code => locale pair.
	 *
	 * @param array<string, string> $locales Map being built.
	 * @param mixed                 $code    Language code.
	 * @param mixed                 $locale  WordPress locale.
	 */
	private static function add_locale( array &$locales, mixed $code, mixed $locale ): void {
		$code = self::canonical_code( $code );
		if ( null !== $code && is_string( $locale ) && 1 === preg_match( '/^[A-Za-z]{2,3}(?:_[A-Za-z0-9]{2,8}){0,3}$/D', $locale ) ) {
			$locales[ $code ] = $locale;
		}
	}

	/**
	 * A language code safe to compare and send, or null.
	 *
	 * @param mixed $code Candidate code.
	 */
	private static function canonical_code( mixed $code ): ?string {
		return is_string( $code ) && 1 === preg_match( self::CODE_PATTERN, $code ) ? $code : null;
	}
}
