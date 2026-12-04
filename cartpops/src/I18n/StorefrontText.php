<?php
/**
 * Store-owner texts as the active page-translation plugin shows them.
 *
 * @package CartPops
 */

declare( strict_types=1 );

namespace CartPops\I18n;

/**
 * Keeps drawer texts that hydrate from state in the shopper's language.
 *
 * TranslatePress translates the finished page HTML but never the JSON state
 * the drawer hydrates from, so a settings text bound to state would replace
 * its translated server output with the original after hydration. WPML and
 * Polylang already translate these texts in the settings option itself.
 */
final class StorefrontText {

	/** TranslatePress's gettext wrappers, which it strips from the finished page. */
	private const TRANSLATEPRESS_MARKER = '/#!trpst#(?:trp-gettext(?:\s+data-trpgettextoriginal=\d{0,20})?|\/trp-gettext)#!trpen#/i';

	/**
	 * Translate a store-owner text the way the page around it is translated.
	 *
	 * @param string $text Text as saved in CartPops settings.
	 */
	public static function translate( string $text ): string {
		if ( '' === trim( $text ) || ! function_exists( 'trp_translate' ) ) {
			return $text;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only check for TranslatePress's editor preview.
		if ( isset( $_REQUEST['trp-edit-translation'] ) ) {
			// The editor must see the original to offer it for translation.
			return $text;
		}

		$translated = self::is_rest_request()
			? self::translatepress_dictionary_translation( $text )
			: trp_translate( $text, null, false );

		return self::plain_translation( $translated, $text );
	}

	/**
	 * Read an existing TranslatePress translation during a REST request.
	 *
	 * TranslatePress returns REST content untouched from trp_translate(), and
	 * translates REST responses only for its own configured routes. Its
	 * dictionary lookup works in any request, for the language in the URL.
	 *
	 * @param string $text Original text.
	 * @return mixed Translation, or null.
	 */
	private static function translatepress_dictionary_translation( string $text ): mixed {
		$language = $GLOBALS['TRP_LANGUAGE'] ?? null;
		if ( ! is_string( $language ) || '' === $language || ! class_exists( 'TRP_Translate_Press' ) ) {
			return null;
		}

		try {
			$query = \TRP_Translate_Press::get_trp_instance()->get_component( 'query' );
			if ( ! is_object( $query ) || ! method_exists( $query, 'get_existing_translations' ) ) {
				return null;
			}
			$rows = $query->get_existing_translations( array( $text ), $language );
		} catch ( \Throwable ) {
			return null;
		}

		$row = is_array( $rows ) ? ( $rows[ $text ] ?? null ) : null;
		return is_object( $row ) && isset( $row->translated ) ? $row->translated : null;
	}

	/** Whether this request is a WordPress REST request. */
	private static function is_rest_request(): bool {
		if ( function_exists( 'wp_is_serving_rest_request' ) ) {
			return wp_is_serving_rest_request();
		}
		return defined( 'REST_REQUEST' ) && REST_REQUEST;
	}

	/**
	 * Reduce a translation to plain text, falling back to the original.
	 *
	 * @param mixed  $translated Translation result.
	 * @param string $text       Original text.
	 */
	private static function plain_translation( mixed $translated, string $text ): string {
		if ( ! is_string( $translated ) ) {
			return $text;
		}

		$translated = trim(
			html_entity_decode(
				wp_strip_all_tags( self::without_translation_markers( $translated ) ),
				ENT_QUOTES | ENT_HTML5,
				'UTF-8'
			)
		);

		return '' !== $translated ? $translated : $text;
	}

	/**
	 * Remove translation-plugin markers before CartPops shortens a text.
	 *
	 * TranslatePress removes its gettext markers from the finished page, but
	 * only whole markers: a label cut inside one would show the remainder.
	 *
	 * @param string $text Possibly wrapped text.
	 */
	public static function without_translation_markers( string $text ): string {
		if ( false === stripos( $text, '#!trpst#' ) ) {
			return $text;
		}

		$stripped = preg_replace( self::TRANSLATEPRESS_MARKER, '', $text );
		return is_string( $stripped ) ? $stripped : $text;
	}
}
