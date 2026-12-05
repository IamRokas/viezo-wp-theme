<?php
/**
 * Seed: Polish Terms of Use text.
 *
 * Puts Viezo's Polish Terms of Use (2026-12) on the Polish page /pl/warunki-korzystania-z-serwisu/.
 * Source: seeds/assets/seo/terms-pl.html (Viezo's text, formatted like the English page; the date
 * line, "1. Wprowadzenie" heading and first sentence were added to mirror the English version).
 *
 * Only fills the page while it is empty (fewer than 100 words), so text edited in the admin is
 * never overwritten. With 100+ words the page becomes indexable automatically (vzo__seo_is_thin_page()).
 *
 * @package Viezo
 */

defined( 'ABSPATH' ) || exit;

return [
	'title'       => 'SEO: Polish Terms of Use text',
	'description' => 'Fills the empty Polish Terms of Use page with Viezo\'s text. Never overwrites a page that already has text.',
	'run'         => function () {
		$file  = get_template_directory() . '/seeds/assets/seo/terms-pl.html';
		$pages = get_posts( [ 'post_type' => 'page', 'name' => 'warunki-korzystania-z-serwisu', 'post_status' => 'any', 'posts_per_page' => 1, 'lang' => '' ] );

		if ( ! $pages ) {
			throw new RuntimeException( 'Polish Terms of Use page (warunki-korzystania-z-serwisu) not found.' );
		}

		if ( ! is_readable( $file ) ) {
			throw new RuntimeException( 'seeds/assets/seo/terms-pl.html is missing.' );
		}

		$page  = $pages[0];
		$words = str_word_count( wp_strip_all_tags( $page->post_content ) );

		if ( $words >= 100 ) {
			return sprintf( 'Page #%d already has text (%d words), left as it is.', $page->ID, $words );
		}

		$result = wp_update_post(
			[
				'ID'           => $page->ID,
				'post_content' => file_get_contents( $file ), // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.
			],
			true
		);

		if ( is_wp_error( $result ) ) {
			throw new RuntimeException( $result->get_error_message() );
		}

		if ( function_exists( 'vzo__llms_flush' ) ) {
			vzo__llms_flush();
		}

		return sprintf( 'Page #%d filled (%d words): %s', $page->ID, str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $page->ID ) ) ), get_permalink( $page->ID ) );
	},
];
