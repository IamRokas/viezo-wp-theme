<?php
/**
 * Seed: machine and fault pages (backlog C-09 / C-10).
 *
 * Creates topic pages such as "Vibration monitoring for industrial fans" in English and Polish,
 * linked as translations, as DRAFTS for review. Built only from the site's designed blocks (the
 * same ones the Sonora page uses), so they look like the rest of the site:
 *
 *   header (topic photo, H1, subtitle and "Build my setup" button inside the header)
 *   → two columns "Why monitor …" (case-study photo)
 *   → cards: the faults
 *   → two columns "How Sonora monitors …" (Sonora's "How does it work?" photo, button)
 *   → two columns "Validated defects in the dashboard" (dashboard screenshot)
 *   → matching case studies → FAQ (with FAQ structured data)
 *
 * Images are found by file name (attachment IDs differ between sites). Content comes only from
 * the existing case studies and facts Viezo approved (no prices, no client names, no new claims).
 *
 * Re-running: a page that is still a draft is rebuilt with the current layout and texts; a
 * published page is left alone, except that an FAQ block without questions gets them filled in.
 *
 * @package Viezo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Topic pages. Per topic: case-study slugs (English), header image file, intro image (photo of a
 * case study), and per language the texts.
 *
 * @return array
 */
$vzo_topic_pages = function () {
	$en_sonora  = home_url( '/for-factory-owners-sonora/' );
	$en_builder = home_url( '/pricing/#setup-builder' );
	$pl_sonora  = home_url( '/pl/sonora/' );
	$pl_builder = home_url( '/pl/ceny/#setup-builder' );

	return [
		'fans' => [
			'cases'        => [ 'fan-bearing-wear', 'fan-imbalance', 'fan-fault', 'exhaust-fan-motor-bearing-fault', 'dryer-fan-motor-fault', 'blower-bearing-wear' ],
			'header_image' => 'factory-fans.jpg',
			'intro_case'   => 'fan-fault',
			'en'           => [
				'slug'        => 'fan-vibration-monitoring',
				'title'       => 'Vibration monitoring for industrial fans',
				'subtitle'    => 'Detect bearing wear, imbalance and impeller damage on exhaust fans, process fans and blowers before they cause unplanned downtime.',
				'seo_title'   => 'Fan Vibration Monitoring: Bearing Wear, Imbalance | Viezo',
				'description' => 'How wireless vibration monitoring detects fan faults early – bearing wear, imbalance and impeller damage – with real examples from industrial plants using Sonora.',
				'button'      => [ 'Build my setup', $en_builder ],
				'intro'       => [
					'Why monitor industrial fans',
					'<p>Exhaust and extraction fans, process and dryer fans and air-injection blowers often run around the clock, and most of their faults develop gradually.</p><p>Vibration monitoring measures the vibration of the fan and its motor continuously and flags changes early, so a repair can be planned instead of being forced by a breakdown.</p>',
				],
				'faults'      => [
					'Fan faults that vibration monitoring detects',
					[
						[ 'Bearing wear', 'In the fan or its motor: vibration rises gradually and characteristic bearing frequencies appear. The most frequent fan fault in the case studies below.' ],
						[ 'Imbalance', 'Dirt or material building up on the impeller shifts its balance and increases vibration at running speed.' ],
						[ 'Impeller damage', 'A sharp rise in vibration can point to a damaged or rubbing impeller.' ],
						[ 'Motor faults', 'Developing damage inside the fan motor.' ],
						[ 'Looseness and misalignment', 'Of the fan, the motor or their mounting.' ],
					],
				],
				'how'         => [
					'How Sonora monitors fans',
					'<p>Sonora sensors are mounted near the bearings of the fan and its motor – usually 1–2 sensors per machine – with glue and a magnet in about a minute, without IT support. They measure vibration and temperature every hour and send the data to a gateway.</p><p>Sonora covers rotating machinery running between 100 and 15,000 RPM.</p>',
				],
				'dashboard'   => [
					'Validated defects in the dashboard',
					'<p>Algorithms analyse the vibration data automatically, and Viezo\'s analytics team reviews potential anomalies. Validated defects appear in the Sonora dashboard with maintenance recommendations.</p><p><a href="' . esc_url( $en_sonora ) . '">More about Sonora</a></p>',
				],
				'cases_title' => 'Fan case studies',
				'all_cases'   => [ 'All case studies', home_url( '/case-studies/' ) ],
				'faq_title'   => 'Frequently asked questions',
				'faq'         => [
					[ 'Can vibration monitoring detect fan imbalance?', '<p>Yes. Imbalance – for example from dirt or material building up on the impeller – increases vibration at the fan\'s running speed. Sonora detects that change; in one of the case studies above, the imbalance was traced to contamination on the fan.</p>' ],
					[ 'Where are the sensors mounted on a fan?', '<p>Usually 1–2 sensors per machine, mounted near the bearings of the fan and its motor. The exact setup depends on the fan\'s design and the components to be monitored.</p>' ],
					[ 'Which fans can Sonora monitor?', '<p>Exhaust and extraction fans, process and dryer fans, blowers and other industrial fans running between 100 and 15,000 RPM. Fans outside this range, or with unusual mounting conditions, are assessed individually.</p>' ],
				],
			],
			'pl'           => [
				'slug'        => 'monitoring-drgan-wentylatorow',
				'title'       => 'Monitoring drgań wentylatorów przemysłowych',
				'subtitle'    => 'Wykrywaj zużycie łożysk, niewyważenie i uszkodzenia wirnika w wentylatorach wyciągowych, procesowych i dmuchawach, zanim spowodują nieplanowany postój.',
				'seo_title'   => 'Monitoring drgań wentylatorów: łożyska, niewyważenie | Viezo',
				'description' => 'Jak bezprzewodowy monitoring drgań wcześnie wykrywa usterki wentylatorów – zużycie łożysk, niewyważenie i uszkodzenia wirnika – na przykładach z zakładów korzystających z Sonora.',
				'button'      => [ 'Skonfiguruj system', $pl_builder ],
				'intro'       => [
					'Dlaczego warto monitorować wentylatory',
					'<p>Wentylatory wyciągowe i odciągowe, procesowe, suszarnicze oraz dmuchawy powietrza często pracują przez całą dobę, a większość ich usterek rozwija się stopniowo.</p><p>Monitoring drgań stale mierzy drgania wentylatora i jego silnika i wcześnie sygnalizuje zmiany, dzięki czemu naprawę można zaplanować, zamiast wymuszać ją awarią.</p>',
				],
				'faults'      => [
					'Usterki wentylatorów wykrywane przez monitoring drgań',
					[
						[ 'Zużycie łożysk', 'Wentylatora lub silnika: drgania stopniowo rosną i pojawiają się charakterystyczne częstotliwości łożyskowe. Najczęstsza usterka wentylatorów w poniższych studiach przypadków.' ],
						[ 'Niewyważenie', 'Brud lub materiał osadzający się na wirniku zaburza jego wyważenie i zwiększa drgania przy prędkości obrotowej.' ],
						[ 'Uszkodzenie wirnika', 'Gwałtowny wzrost drgań może wskazywać na uszkodzony lub ocierający wirnik.' ],
						[ 'Usterki silnika', 'Rozwijające się uszkodzenia wewnątrz silnika wentylatora.' ],
						[ 'Luzy i niewspółosiowość', 'Wentylatora, silnika lub ich mocowania.' ],
					],
				],
				'how'         => [
					'Jak Sonora monitoruje wentylatory',
					'<p>Czujniki Sonora montuje się przy łożyskach wentylatora i jego silnika – zwykle 1–2 czujniki na maszynę – klejem i magnesem w około minutę, bez udziału działu IT. Co godzinę mierzą drgania i temperaturę, a dane przesyłają do bramki.</p><p>Sonora obejmuje maszyny wirujące pracujące w zakresie od 100 do 15 000 obr./min.</p>',
				],
				'dashboard'   => [
					'Potwierdzone usterki w panelu',
					'<p>Algorytmy automatycznie analizują dane o drganiach, a zespół analityków Viezo weryfikuje potencjalne anomalie. Potwierdzone usterki pojawiają się w panelu Sonora wraz z zaleceniami dla służb utrzymania ruchu.</p><p><a href="' . esc_url( $pl_sonora ) . '">Więcej o Sonora</a></p>',
				],
				'cases_title' => 'Studia przypadków: wentylatory',
				'all_cases'   => [ 'Wszystkie studia przypadków', home_url( '/pl/studia-przypadkow/' ) ],
				'faq_title'   => 'Najczęściej zadawane pytania',
				'faq'         => [
					[ 'Czy monitoring drgań wykrywa niewyważenie wentylatora?', '<p>Tak. Niewyważenie – np. przez brud lub materiał osadzający się na wirniku – zwiększa drgania przy prędkości obrotowej wentylatora. Sonora wykrywa tę zmianę; w jednym z powyższych przypadków przyczyną niewyważenia okazało się zanieczyszczenie wentylatora.</p>' ],
					[ 'Gdzie montuje się czujniki na wentylatorze?', '<p>Zwykle 1–2 czujniki na maszynę, montowane przy łożyskach wentylatora i jego silnika. Dokładna konfiguracja zależy od budowy wentylatora i monitorowanych podzespołów.</p>' ],
					[ 'Jakie wentylatory może monitorować Sonora?', '<p>Wentylatory wyciągowe i odciągowe, procesowe i suszarnicze, dmuchawy oraz inne wentylatory przemysłowe pracujące w zakresie od 100 do 15 000 obr./min. Wentylatory spoza tego zakresu lub o nietypowych warunkach montażu oceniamy indywidualnie.</p>' ],
				],
			],
		],
	];
};

/**
 * Turn [ sub-field name => value ] into ACF raw values keyed by field key, following the layout's
 * sub-fields (groups and repeaters included), so nothing is hardcoded.
 *
 * @param array $fields ACF sub-field definitions.
 * @param array $values Values by name.
 * @return array
 */
$vzo_acf_by_name = function ( array $fields, array $values ) use ( &$vzo_acf_by_name ) {
	$out = [];

	foreach ( $fields as $field ) {
		if ( ! array_key_exists( $field['name'], $values ) ) {
			continue;
		}

		$value = $values[ $field['name'] ];

		if ( 'group' === $field['type'] ) {
			$value = $vzo_acf_by_name( $field['sub_fields'], (array) $value );
		} elseif ( 'repeater' === $field['type'] ) {
			$value = array_map(
				function ( $row ) use ( $field, $vzo_acf_by_name ) {
					return $vzo_acf_by_name( $field['sub_fields'], (array) $row );
				},
				(array) $value
			);
		}

		$out[ $field['key'] ] = $value;
	}

	return $out;
};

/**
 * Attachment ID by file name (e.g. "factory-fans.jpg"), or 0.
 *
 * @param string $filename File name.
 * @return int
 */
$vzo_attachment_by_file = function ( $filename ) {
	global $wpdb;

	$base = pathinfo( $filename, PATHINFO_FILENAME );
	$ext  = pathinfo( $filename, PATHINFO_EXTENSION );

	// "factory-fans.jpg", also when WordPress stored it as "factory-fans-scaled.jpg" or "-1.jpg".
	$ids = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND ( meta_value LIKE %s OR meta_value LIKE %s OR meta_value LIKE %s ) ORDER BY post_id ASC",
			'%/' . $wpdb->esc_like( $filename ),
			'%/' . $wpdb->esc_like( $base . '-scaled.' . $ext ),
			'%/' . $wpdb->esc_like( $base ) . '-_.' . $wpdb->esc_like( $ext )
		)
	);

	return $ids ? (int) $ids[0] : 0;
};

return [
	'title'       => 'SEO: machine and fault pages (drafts)',
	'description' => 'Creates topic pages ("Vibration monitoring for industrial fans", …) in English and Polish as drafts, built from the site\'s designed blocks. Re-running rebuilds pages that are still drafts; published pages are left alone (only an empty FAQ gets filled).',
	'run'         => function () use ( $vzo_topic_pages, $vzo_acf_by_name, $vzo_attachment_by_file ) {
		if ( ! function_exists( 'pll_set_post_language' ) ) {
			throw new RuntimeException( 'Polylang is not active.' );
		}

		// Layout definitions of the Blocks flexible content field.
		$blocks_field = acf_get_field( 'field_622ba61b52bfa' );
		$layouts      = [];

		foreach ( (array) ( $blocks_field['layouts'] ?? [] ) as $layout ) {
			$layouts[ $layout['name'] ] = $layout;
		}

		foreach ( [ 'two_column_image_right', 'cards', 'case_studies', 'faq' ] as $needed ) {
			if ( empty( $layouts[ $needed ] ) ) {
				throw new RuntimeException( sprintf( 'Block layout "%s" is missing.', $needed ) );
			}
		}

		$find_case = function ( $slug, $lang ) {
			$posts = get_posts( [ 'post_type' => 'case-study', 'name' => $slug, 'post_status' => 'publish', 'posts_per_page' => 1, 'lang' => '' ] );

			if ( ! $posts ) {
				return 0;
			}

			return 'en' === $lang ? (int) $posts[0]->ID : (int) pll_get_post( $posts[0]->ID, $lang );
		};

		// Shared images from the Sonora page (installation photo, dashboard screenshot).
		$how_image  = $vzo_attachment_by_file( 'Mask-grouip.jpg' );
		$dash_image = $vzo_attachment_by_file( 'Defects-Catalogue.png' );

		$no_sync  = '__return_empty_array';
		$acf_sync = [ 'WP_Syntex\\Polylang_Pro\\Integrations\\ACF\\Dispatcher', 'update' ];
		$had_acf  = has_filter( 'acf/update_value', $acf_sync );
		add_filter( 'pll_copy_post_metas', $no_sync, 999 );
		remove_filter( 'acf/update_value', $acf_sync, 5 );

		$report = [];

		try {
			foreach ( $vzo_topic_pages() as $topic => $def ) {
				$created      = [];
				$header_image = $vzo_attachment_by_file( $def['header_image'] );
				$intro_case   = $find_case( $def['intro_case'], 'en' );
				$intro_image  = $intro_case ? (int) get_post_thumbnail_id( $intro_case ) : 0;

				foreach ( [ 'en', 'pl' ] as $lang ) {
					$t        = $def[ $lang ];
					$existing = get_posts( [ 'post_type' => 'page', 'name' => $t['slug'], 'post_status' => 'any', 'posts_per_page' => 1, 'lang' => '' ] );
					$cases    = array_values( array_filter( array_map( function ( $slug ) use ( $find_case, $lang ) { return $find_case( $slug, $lang ); }, $def['cases'] ) ) );

					// Block values by sub-field name, in page order.
					$blocks = [
						[ 'two_column_image_right', [
							'data'     => [ 'title' => $t['intro'][0], 'text' => $t['intro'][1], 'variant' => 'regular-size', 'image_proportion' => 0 ],
							'image'    => $intro_image,
							'settings' => [ 'border_top' => 0 ],
						] ],
						[ 'cards', [
							'title'        => $t['faults'][0],
							'subtitle'     => '',
							'cards'        => array_map( function ( $c ) { return [ 'title' => $c[0], 'content' => $c[1] ]; }, $t['faults'][1] ),
							'card_numbers' => 0,
						] ],
						// Right-image block like the Sonora page ("two_column_image_left" regular-size collapses its image).
						[ 'two_column_image_right', [
							'data'     => [ 'title' => $t['how'][0], 'text' => $t['how'][1], 'variant' => 'regular-size', 'image_proportion' => 0, 'button' => [ 'title' => $t['button'][0], 'url' => $t['button'][1], 'target' => '' ] ],
							'image'    => $how_image,
							'settings' => [ 'border_top' => 1 ],
						] ],
						[ 'two_column_image_right', [
							'data'     => [ 'title' => $t['dashboard'][0], 'text' => $t['dashboard'][1], 'variant' => 'wide-two-col', 'image_proportion' => 0 ],
							'image'    => $dash_image,
							'settings' => [ 'border_top' => 0 ],
						] ],
						[ 'case_studies', [
							'title'    => $t['cases_title'],
							'cases'    => $cases,
							'see_more' => [ 'title' => $t['all_cases'][0], 'url' => $t['all_cases'][1], 'target' => '' ],
						] ],
						[ 'faq', [
							'title'    => $t['faq_title'],
							'subtitle' => '',
							'items'    => array_map( function ( $q ) { return [ 'question' => $q[0], 'answer' => $q[1] ]; }, $t['faq'] ),
							'settings' => [ 'border_top' => 0, 'border_bottom' => 0, 'schema' => 1 ],
						] ],
					];
					$faq_index = count( $blocks ) - 1;

					if ( $existing && 'draft' !== $existing[0]->post_status ) {
						// Published (or scheduled): never rebuilt. Only an FAQ without questions is filled.
						$page_id          = (int) $existing[0]->ID;
						$created[ $lang ] = $page_id;
						$raw              = (array) get_field( 'field_622ba61b52bfa', $page_id, false );
						$found            = array_search( 'faq', wp_list_pluck( $raw, 'acf_fc_layout' ), true );

						if ( false !== $found && ! vzo__seed_faq_count( $page_id, $found ) ) {
							vzo__seed_write_layout_meta( $page_id, $found, $layouts['faq'], end( $blocks )[1] );
							$report[] = sprintf( '%s/%s: published (#%d), empty FAQ filled', $topic, $lang, $page_id );
						} else {
							$report[] = sprintf( '%s/%s: published (#%d), left as it is', $topic, $lang, $page_id );
						}

						continue;
					}

					$postarr = [
						'post_type'    => 'page',
						'post_status'  => 'draft',
						'post_title'   => $t['title'],
						'post_name'    => $t['slug'],
						'post_content' => '',
					];

					if ( $existing ) {
						$postarr['ID'] = (int) $existing[0]->ID;
						$page_id       = wp_update_post( $postarr, true );
					} else {
						$page_id = wp_insert_post( $postarr, true );
					}

					if ( is_wp_error( $page_id ) ) {
						throw new RuntimeException( $page_id->get_error_message() );
					}

					pll_set_post_language( $page_id, $lang );

					// Header: topic photo; subtitle and button inside the header.
					update_field( 'field_622b72d772814', 'big', $page_id );
					update_field( 'field_622b730b72815', $t['title'], $page_id );
					update_field( 'field_622b731e72816', $t['subtitle'], $page_id );
					update_field( 'field_67d439807a2cb', 0, $page_id );
					update_field( 'field_622b733372817', [ 'title' => $t['button'][0], 'url' => $t['button'][1], 'target' => '' ], $page_id );

					if ( $header_image ) {
						update_field( 'field_622bad52103f6', $header_image, $page_id );
					}

					// Blocks: save through ACF, then write every value directly so none is left empty.
					$rows = [];

					foreach ( $blocks as $block ) {
						$rows[] = [ 'acf_fc_layout' => $block[0] ] + $vzo_acf_by_name( $layouts[ $block[0] ]['sub_fields'], $block[1] );
					}

					update_field( 'field_622ba61b52bfa', $rows, $page_id );

					foreach ( $blocks as $index => $block ) {
						vzo__seed_write_layout_meta( $page_id, $index, $layouts[ $block[0] ], $block[1] );
					}

					if ( ! vzo__seed_faq_count( $page_id, $faq_index ) ) {
						throw new RuntimeException( sprintf( '%s/%s: page #%d saved but its FAQ questions could not be stored.', $topic, $lang, $page_id ) );
					}

					update_post_meta( $page_id, '_yoast_wpseo_title', $t['seo_title'] );
					update_post_meta( $page_id, '_yoast_wpseo_metadesc', $t['description'] );

					$created[ $lang ] = (int) $page_id;
					$report[]         = sprintf( '%s/%s: draft #%d %s (%d case studies, images: header %s, intro %s, how %s, dashboard %s)', $topic, $lang, $page_id, $existing ? 'rebuilt' : 'created', count( $cases ), $header_image ? 'ok' : 'missing', $intro_image ? 'ok' : 'missing', $how_image ? 'ok' : 'missing', $dash_image ? 'ok' : 'missing' );
				}

				if ( count( $created ) > 1 ) {
					pll_save_post_translations( $created );
				}
			}
		} finally {
			remove_filter( 'pll_copy_post_metas', $no_sync, 999 );

			if ( false !== $had_acf ) {
				add_filter( 'acf/update_value', $acf_sync, 5, 3 );
			}
		}

		return implode( '. ', $report ) . '. Review the drafts under Pages, then publish.';
	},
];
