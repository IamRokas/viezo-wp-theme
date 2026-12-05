<?php
/**
 * Seed: machine and fault pages (backlog C-09 / C-10).
 *
 * Creates topic pages such as "Vibration monitoring for industrial fans" in English and Polish,
 * linked as translations, as DRAFTS for review. Each page is built from existing parts:
 * page header (H1, subtitle, background photo from one of its case studies, "Build my setup"
 * button), explanatory text in the page content, the matching case studies (case_studies block)
 * and questions (faq block, with FAQ structured data).
 *
 * Content comes only from the existing case studies and facts Viezo approved (no prices, no
 * client names, no new claims; see docs/seo-geo/04-backlog/client-questions-2026-10.md).
 * Pages that already exist (by slug) are skipped, so re-running only adds new topics; an existing
 * page whose FAQ block has no questions gets them filled in.
 *
 * Start: one sample page (fans). More topics are added to $vzo_topic_pages after Viezo approves it.
 *
 * @package Viezo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Topic pages. Per topic: case-study slugs (English), the case study whose photo is the header
 * background, and per language: slug, title (H1), subtitle, Google title, description, content,
 * case block title, FAQ.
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
			'cases'      => [ 'fan-bearing-wear', 'fan-imbalance', 'fan-fault', 'exhaust-fan-motor-bearing-fault', 'dryer-fan-motor-fault', 'blower-bearing-wear' ],
			'background' => 'fan-fault',
			'en'         => [
				'slug'        => 'fan-vibration-monitoring',
				'title'       => 'Vibration monitoring for industrial fans',
				'subtitle'    => 'Detect bearing wear, imbalance and impeller damage on exhaust fans, process fans and blowers before they cause unplanned downtime.',
				'seo_title'   => 'Fan Vibration Monitoring: Bearing Wear, Imbalance | Viezo',
				'description' => 'How wireless vibration monitoring detects fan faults early – bearing wear, imbalance and impeller damage – with real examples from industrial plants using Sonora.',
				'button'      => [ 'Build my setup', $en_builder ],
				'content'     => '<p><strong>Industrial fans</strong> – exhaust and extraction fans, process and dryer fans, air-injection blowers – often run around the clock, and most of their faults develop gradually. Vibration monitoring measures the vibration of the fan and its motor continuously and flags changes early, so a repair can be planned instead of being forced by a breakdown.</p>'
					. '<h2>Fan faults that vibration monitoring detects</h2>'
					. '<ul>'
					. '<li><strong>Bearing wear</strong> in the fan or its motor: vibration levels rise gradually and characteristic bearing frequencies appear. It is the most frequent fan fault in the case studies below.</li>'
					. '<li><strong>Imbalance</strong>: dirt or material building up on the impeller shifts its balance and increases vibration at running speed.</li>'
					. '<li><strong>Impeller damage</strong>: a sharp rise in vibration can point to a damaged or rubbing impeller.</li>'
					. '<li><strong>Motor faults</strong>: developing damage inside the fan motor.</li>'
					. '<li><strong>Looseness and misalignment</strong> of the fan, the motor or their mounting.</li>'
					. '</ul>'
					. '<h2>How Sonora monitors fans</h2>'
					. '<p>Sonora sensors are mounted near the bearings of the fan and its motor – usually 1–2 sensors per machine – with glue and a magnet in about a minute, without IT support. They measure vibration and temperature every hour and send the data to a gateway. Algorithms analyse the data automatically, Viezo\'s analytics team reviews potential anomalies, and validated defects appear in the Sonora dashboard with maintenance recommendations.</p>'
					. '<p>Sonora covers rotating machinery running between 100 and 15,000 RPM. Read more on the <a href="' . esc_url( $en_sonora ) . '">Sonora page</a>, or see what a setup for your plant would look like in the <a href="' . esc_url( $en_builder ) . '">setup builder</a>.</p>',
				'cases_title' => 'Fan case studies',
				'all_cases'   => [ 'All case studies', home_url( '/case-studies/' ) ],
				'faq_title'   => 'Frequently asked questions',
				'faq'         => [
					[ 'Can vibration monitoring detect fan imbalance?', '<p>Yes. Imbalance – for example from dirt or material building up on the impeller – increases vibration at the fan\'s running speed. Sonora detects that change; in one of the case studies above, the imbalance was traced to contamination on the fan.</p>' ],
					[ 'Where are the sensors mounted on a fan?', '<p>Usually 1–2 sensors per machine, mounted near the bearings of the fan and its motor. The exact setup depends on the fan\'s design and the components to be monitored.</p>' ],
					[ 'Which fans can Sonora monitor?', '<p>Exhaust and extraction fans, process and dryer fans, blowers and other industrial fans running between 100 and 15,000 RPM. Fans outside this range, or with unusual mounting conditions, are assessed individually.</p>' ],
				],
			],
			'pl'         => [
				'slug'        => 'monitoring-drgan-wentylatorow',
				'title'       => 'Monitoring drgań wentylatorów przemysłowych',
				'subtitle'    => 'Wykrywaj zużycie łożysk, niewyważenie i uszkodzenia wirnika w wentylatorach wyciągowych, procesowych i dmuchawach, zanim spowodują nieplanowany postój.',
				'seo_title'   => 'Monitoring drgań wentylatorów: łożyska, niewyważenie | Viezo',
				'description' => 'Jak bezprzewodowy monitoring drgań wcześnie wykrywa usterki wentylatorów – zużycie łożysk, niewyważenie i uszkodzenia wirnika – na przykładach z zakładów korzystających z Sonora.',
				'button'      => [ 'Skonfiguruj system', $pl_builder ],
				'content'     => '<p><strong>Wentylatory przemysłowe</strong> – wyciągowe i odciągowe, procesowe, suszarnicze oraz dmuchawy powietrza – często pracują przez całą dobę, a większość ich usterek rozwija się stopniowo. Monitoring drgań stale mierzy drgania wentylatora i jego silnika i wcześnie sygnalizuje zmiany, dzięki czemu naprawę można zaplanować, zamiast wymuszać ją awarią.</p>'
					. '<h2>Usterki wentylatorów wykrywane przez monitoring drgań</h2>'
					. '<ul>'
					. '<li><strong>Zużycie łożysk</strong> wentylatora lub silnika: poziom drgań stopniowo rośnie i pojawiają się charakterystyczne częstotliwości łożyskowe. To najczęstsza usterka wentylatorów w poniższych studiach przypadków.</li>'
					. '<li><strong>Niewyważenie</strong>: brud lub materiał osadzający się na wirniku zaburza jego wyważenie i zwiększa drgania przy prędkości obrotowej.</li>'
					. '<li><strong>Uszkodzenie wirnika</strong>: gwałtowny wzrost drgań może wskazywać na uszkodzony lub ocierający wirnik.</li>'
					. '<li><strong>Usterki silnika</strong>: rozwijające się uszkodzenia wewnątrz silnika wentylatora.</li>'
					. '<li><strong>Luzy i niewspółosiowość</strong> wentylatora, silnika lub ich mocowania.</li>'
					. '</ul>'
					. '<h2>Jak Sonora monitoruje wentylatory</h2>'
					. '<p>Czujniki Sonora montuje się przy łożyskach wentylatora i jego silnika – zwykle 1–2 czujniki na maszynę – klejem i magnesem w około minutę, bez udziału działu IT. Co godzinę mierzą drgania i temperaturę, a dane przesyłają do bramki. Algorytmy automatycznie analizują dane, zespół analityków Viezo weryfikuje potencjalne anomalie, a potwierdzone usterki pojawiają się w panelu Sonora wraz z zaleceniami dla służb utrzymania ruchu.</p>'
					. '<p>Sonora obejmuje maszyny wirujące pracujące w zakresie od 100 do 15 000 obr./min. Więcej na <a href="' . esc_url( $pl_sonora ) . '">stronie Sonora</a>; konfigurację dla swojego zakładu sprawdzisz w <a href="' . esc_url( $pl_builder ) . '">konfiguratorze</a>.</p>',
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

return [
	'title'       => 'SEO: machine and fault pages (drafts)',
	'description' => 'Creates topic pages ("Vibration monitoring for industrial fans", …) in English and Polish as drafts for review: text, matching case studies and FAQ. Skips pages that already exist.',
	'run'         => function () use ( $vzo_topic_pages, $vzo_acf_by_name ) {
		if ( ! function_exists( 'pll_set_post_language' ) ) {
			throw new RuntimeException( 'Polylang is not active.' );
		}

		// Layout definitions of the Blocks flexible content field.
		$blocks_field = acf_get_field( 'field_622ba61b52bfa' );
		$layouts      = [];

		foreach ( (array) ( $blocks_field['layouts'] ?? [] ) as $layout ) {
			$layouts[ $layout['name'] ] = $layout;
		}

		foreach ( [ 'case_studies', 'faq' ] as $needed ) {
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

		$no_sync  = '__return_empty_array';
		$acf_sync = [ 'WP_Syntex\\Polylang_Pro\\Integrations\\ACF\\Dispatcher', 'update' ];
		$had_acf  = has_filter( 'acf/update_value', $acf_sync );
		add_filter( 'pll_copy_post_metas', $no_sync, 999 );
		remove_filter( 'acf/update_value', $acf_sync, 5 );

		$report = [];

		try {
			foreach ( $vzo_topic_pages() as $topic => $def ) {
				$created = [];

				foreach ( [ 'en', 'pl' ] as $lang ) {
					$t        = $def[ $lang ];
					$existing = get_posts( [ 'post_type' => 'page', 'name' => $t['slug'], 'post_status' => 'any', 'posts_per_page' => 1, 'lang' => '' ] );

					$cases      = array_values( array_filter( array_map( function ( $slug ) use ( $find_case, $lang ) { return $find_case( $slug, $lang ); }, $def['cases'] ) ) );
					$faq_values = [
						'title'    => $t['faq_title'],
						'subtitle' => '',
						'items'    => array_map( function ( $q ) { return [ 'question' => $q[0], 'answer' => $q[1] ]; }, $t['faq'] ),
						'settings' => [ 'border_top' => 0, 'border_bottom' => 0, 'schema' => 1 ],
					];

					if ( $existing ) {
						$page_id          = (int) $existing[0]->ID;
						$created[ $lang ] = $page_id;
						$raw              = (array) get_field( 'field_622ba61b52bfa', $page_id, false );
						$faq_index        = array_search( 'faq', wp_list_pluck( $raw, 'acf_fc_layout' ), true );

						// Existing page: only fill an FAQ block that was left without questions.
						if ( false !== $faq_index && ! vzo__seed_faq_count( $page_id, $faq_index ) ) {
							vzo__seed_write_layout_meta( $page_id, $faq_index, $layouts['faq'], $faq_values );
							$report[] = sprintf( '%s/%s: exists (#%d), empty FAQ filled with %d questions', $topic, $lang, $page_id, vzo__seed_faq_count( $page_id, $faq_index ) );
						} else {
							$report[] = sprintf( '%s/%s: exists (#%d), skipped', $topic, $lang, $page_id );
						}

						continue;
					}

					$page_id = wp_insert_post(
						[
							'post_type'    => 'page',
							'post_status'  => 'draft',
							'post_title'   => $t['title'],
							'post_name'    => $t['slug'],
							'post_content' => $t['content'],
						],
						true
					);

					if ( is_wp_error( $page_id ) ) {
						throw new RuntimeException( $page_id->get_error_message() );
					}

					pll_set_post_language( $page_id, $lang );

					// Header (field group "Header").
					update_field( 'field_622b72d772814', 'big', $page_id );
					update_field( 'field_622b730b72815', $t['title'], $page_id );
					update_field( 'field_622b731e72816', $t['subtitle'], $page_id );
					update_field( 'field_67d439807a2cb', 1, $page_id );
					update_field( 'field_622b733372817', [ 'title' => $t['button'][0], 'url' => $t['button'][1], 'target' => '' ], $page_id );

					$bg_case = $find_case( $def['background'], 'en' );
					$bg      = $bg_case ? (int) get_post_thumbnail_id( $bg_case ) : 0;

					if ( $bg ) {
						update_field( 'field_622bad52103f6', $bg, $page_id );
					}

					// Blocks: matching case studies, then questions.
					$rows   = [];
					$rows[] = [ 'acf_fc_layout' => 'case_studies' ] + $vzo_acf_by_name(
						$layouts['case_studies']['sub_fields'],
						[
							'title'    => $t['cases_title'],
							'cases'    => $cases,
							'see_more' => [ 'title' => $t['all_cases'][0], 'url' => $t['all_cases'][1], 'target' => '' ],
						]
					);
					$case_values = [
						'title'    => $t['cases_title'],
						'cases'    => $cases,
						'see_more' => [ 'title' => $t['all_cases'][0], 'url' => $t['all_cases'][1], 'target' => '' ],
					];
					$rows[]      = [ 'acf_fc_layout' => 'faq' ] + $vzo_acf_by_name( $layouts['faq']['sub_fields'], $faq_values );

					update_field( 'field_622ba61b52bfa', $rows, $page_id );

					// Write both blocks' values directly as well, so they are never left empty.
					vzo__seed_write_layout_meta( $page_id, 0, $layouts['case_studies'], $case_values );
					vzo__seed_write_layout_meta( $page_id, 1, $layouts['faq'], $faq_values );

					if ( ! vzo__seed_faq_count( $page_id, 1 ) ) {
						throw new RuntimeException( sprintf( '%s/%s: page #%d created but its FAQ questions could not be saved.', $topic, $lang, $page_id ) );
					}

					update_post_meta( $page_id, '_yoast_wpseo_title', $t['seo_title'] );
					update_post_meta( $page_id, '_yoast_wpseo_metadesc', $t['description'] );

					$created[ $lang ] = (int) $page_id;
					$report[]         = sprintf( '%s/%s: draft #%d with %d case studies', $topic, $lang, $page_id, count( $cases ) );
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
