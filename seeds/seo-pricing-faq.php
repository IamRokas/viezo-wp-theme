<?php
/**
 * Seed: FAQ block on the Pricing pages (English + Polish).
 *
 * The first answer is Viezo's own text on what determines the size of a Sonora setup (2026-12-05).
 * No prices or price ranges (Viezo's rule). The other two answers are the approved ones from the
 * Sonora FAQ (seeds/seo-sonora-faq.php). Inserted before the "Embed code" block; skips pages that
 * already have an FAQ block.
 *
 * @package Viezo
 */

defined( 'ABSPATH' ) || exit;

/**
 * FAQ content per language.
 *
 * @return array
 */
$vzo_pricing_faq = function () {
	return [
		'en' => [
			'title' => 'Sizing your Sonora system',
			'items' => [
				[
					'How many sensors and gateways will I need?',
					'<p>The size of your Sonora monitoring system depends on the number of machines you want to monitor and their configuration. Typically, each machine requires 1–2 sensors, with approximately one gateway per 10 sensors, depending on the installation environment and site layout.</p>',
				],
				[
					'How long does installation take, and does it need IT?',
					'<p>Installing a Sonora sensor takes about 1 minute: it is mounted with glue and a magnet, and no IT support is needed. Connecting the gateway may need help from IT, depending on the factory\'s network.</p>',
				],
				[
					'Which machines can Sonora monitor?',
					'<p>Sonora monitors rotating industrial machinery running between 100 and 15,000 RPM, including motors, pumps, compressors, fans, gearboxes, spindles and conveyors.</p><p>Machines outside this range, or with unsuitable mounting conditions, are assessed individually.</p>',
				],
			],
		],
		'pl' => [
			'title' => 'Jak dobrać wielkość systemu Sonora',
			'items' => [
				[
					'Ilu czujników i bramek będę potrzebować?',
					'<p>Wielkość systemu monitoringu Sonora zależy od liczby maszyn, które chcesz monitorować, i od ich konfiguracji. Zwykle na jedną maszynę potrzeba 1–2 czujników, a jedna bramka obsługuje około 10 czujników – w zależności od warunków instalacji i układu zakładu.</p>',
				],
				[
					'Ile trwa instalacja i czy potrzebny jest dział IT?',
					'<p>Montaż czujnika Sonora trwa około 1 minuty: mocuje się go klejem i magnesem, bez udziału działu IT. Podłączenie bramki (gateway) może wymagać pomocy IT, w zależności od konfiguracji sieci w zakładzie.</p>',
				],
				[
					'Jakie maszyny może monitorować Sonora?',
					'<p>Sonora monitoruje przemysłowe maszyny wirujące pracujące w zakresie od 100 do 15 000 obr./min, m.in. silniki, pompy, sprężarki, wentylatory, przekładnie, wrzeciona i przenośniki.</p><p>Maszyny spoza tego zakresu lub o nietypowych warunkach montażu oceniamy indywidualnie.</p>',
				],
			],
		],
	];
};

return [
	'title'       => 'SEO: FAQ on the Pricing pages',
	'description' => 'Adds an FAQ block (3 questions incl. how many sensors and gateways, English and Polish, no prices) to the Pricing pages. Skips pages that already have an FAQ block.',
	'run'         => function () use ( $vzo_pricing_faq ) {
		return vzo__seed_add_faq_block( 'templates/pricing-setup.php', $vzo_pricing_faq(), 'embed_code' );
	},
];
