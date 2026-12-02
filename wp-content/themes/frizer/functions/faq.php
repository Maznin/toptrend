<?php

/**
 * FAQ on the Kontakt page (visible Q&As + matching FAQPage schema) and the salon facts
 * (hours, booking) shown as plain text there, so search engines and AI assistants can quote them.
 *
 * Only facts already published on the site go here. Owner-dependent answers (payment by card,
 * walk-ins, service durations) are left out on purpose: don't guess them.
 * Opening hours are also hardcoded in functions/setup.php (schema), blocks/working-hours and
 * functions/page-intros.php: keep them in step.
 */

/** Slug of the page that shows the FAQ. */
const FRIZER_FAQ_PAGE = 'kontakt';

function frizer_hours_text() {
    return 'Radnim danima (ponedeljak–petak) od 9:30 do 20:00, subotom od 9:00 do 16:00. Nedeljom ne radimo.';
}

/**
 * "600 din" for an Amelia service ID, or '' if the service is missing (price taken from Amelia,
 * like the price list, so the FAQ can't drift from it).
 */
function frizer_service_price($service_id) {
    static $prices = null;
    if ($prices === null) {
        $prices = [];
        foreach (get_amelia_services() as $service) {
            $prices[(int) $service->id] = (float) $service->price;
        }
    }
    $price = $prices[(int) $service_id] ?? 0;
    return $price > 0 ? number_format($price, 0, ',', '.') . ' din' : '';
}

/**
 * "Šišanje mašinicom 500 din, klasično 600 din" from [label => Amelia service ID]; skips services
 * that no longer exist. Returns '' when none are found.
 */
function frizer_price_list_text(array $items) {
    $parts = [];
    foreach ($items as $label => $service_id) {
        $price = frizer_service_price($service_id);
        if ($price !== '') {
            $parts[] = $label . ' ' . $price;
        }
    }
    return implode(', ', $parts);
}

/** Phone numbers from the ACF contact options: "060 / 6225552, 061 / 6680890 ili 060 / 0320705". */
function frizer_phones_text() {
    $contact = function_exists('get_field') ? (get_field('contact_info', 'options') ?: []) : [];
    $numbers = [];
    foreach ($contact['phones'] ?? [] as $row) {
        if (!empty($row['phone']['title'])) {
            $numbers[] = $row['phone']['title'];
        }
    }
    if (count($numbers) < 2) {
        return implode('', $numbers);
    }
    $last = array_pop($numbers);
    return implode(', ', $numbers) . ' ili ' . $last;
}

/**
 * The questions and answers. Answers may contain links; the schema gets the same text.
 */
function frizer_faq_items() {
    $booking = esc_url(frizer_booking_url());
    $men     = esc_url(home_url('/muske-usluge/'));
    $women   = esc_url(home_url('/zenske-usluge/'));
    $phones  = frizer_phones_text();
    $by_phone = $phones ? 'telefonom, na ' . $phones : 'telefonom';

    $items = [];

    $items[] = [
        'q' => 'Kako mogu da zakažem termin?',
        'a' => sprintf(
            'Muške usluge možete <a href="%s">zakazati online</a>: izaberete uslugu i slobodan termin. Ženske usluge zakazujete %s.',
            $booking,
            $by_phone
        ),
    ];

    $items[] = [
        'q' => 'Koje je radno vreme salona?',
        'a' => frizer_hours_text(),
    ];

    $items[] = [
        'q' => 'Da li radite nedeljom?',
        'a' => 'Ne, nedeljom je salon zatvoren. Radimo od ponedeljka do petka od 9:30 do 20:00 i subotom od 9:00 do 16:00.',
    ];

    $items[] = [
        'q' => 'Gde se nalazi salon?',
        'a' => 'U centru Niša, u Jugovićevoj 1 (lokal 7).',
    ];

    $items[] = [
        'q' => 'Da li radite i muške i ženske usluge?',
        'a' => sprintf(
            'Da. Za muškarce radimo šišanje, brijanje, oblikovanje i farbanje brade, farbanje kose i tretmane kose (<a href="%s">muške usluge i cene</a>). Za žene radimo šišanje, feniranje, farbanje, pramenove, balejaž, minival, svečane frizure i negu kose (<a href="%s">ženske usluge i cene</a>).',
            $men,
            $women
        ),
    ];

    $men_cut = frizer_price_list_text([
        'Šišanje mašinicom' => 40,
        'klasično šišanje'  => 41,
        'šišanje na fade'   => 42,
        'brijanje'          => 44,
    ]);
    if ($men_cut) {
        $items[] = [
            'q' => 'Koliko košta muško šišanje?',
            'a' => sprintf('%s. Sve cene su u <a href="%s">cenovniku muških usluga</a>.', $men_cut, $men),
        ];
    }

    $women_cut = frizer_price_list_text([
        'Žensko šišanje'                => 8,
        'šišanje i feniranje'           => 9,
        'šišanje i feniranje duge kose' => 12,
    ]);
    if ($women_cut) {
        $items[] = [
            'q' => 'Koliko košta žensko šišanje?',
            'a' => sprintf('%s. Kod nekih usluga cena zavisi od dužine kose; sve cene su u <a href="%s">cenovniku ženskih usluga</a>.', $women_cut, $women),
        ];
    }

    $color = frizer_price_list_text([
        'Izvlačenje pramenova (po pramenu)' => 28,
        'farbanje komplet'                  => 14,
        'farbanje sa bojom mušterije'       => 13,
        'balejaž'                           => 22,
        'miliranje u dve boje'              => 21,
    ]);
    if ($color) {
        $items[] = [
            'q' => 'Koliko košta farbanje i izvlačenje pramenova?',
            'a' => sprintf('%s. Ostale cene su u <a href="%s">cenovniku ženskih usluga</a>.', $color, $women),
        ];
    }

    return $items;
}

function frizer_is_faq_page() {
    return is_page(FRIZER_FAQ_PAGE);
}

/**
 * Outputs the FAQ section. Called from the contact block, only on the Kontakt page.
 */
function frizer_page_faq() {
    if (!frizer_is_faq_page()) {
        return;
    }
    $items = frizer_faq_items();
    if (!$items) {
        return;
    }
    ?>
    <section class="faq section-padding" id="cesta-pitanja">
        <div class="container faq__inner">
            <span class="section-subtitle"><?php _e('Pitanja', 'frizer'); ?></span>
            <h2 class="section-title">Česta pitanja</h2>
            <dl class="faq__list">
                <?php foreach ($items as $item) : ?>
                    <div class="faq__item">
                        <dt class="faq__question"><?php echo esc_html($item['q']); ?></dt>
                        <dd class="faq__answer"><?php echo wp_kses($item['a'], ['a' => ['href' => []]]); ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </div>
    </section>
    <?php
}

/**
 * FAQPage schema with the same questions and answers as the visible FAQ, added to Yoast's graph
 * (or as a standalone block without Yoast).
 */
function frizer_faq_schema() {
    $entities = [];
    foreach (frizer_faq_items() as $item) {
        $entities[] = [
            '@type'          => 'Question',
            'name'           => $item['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => wp_kses($item['a'], ['a' => ['href' => []]]),
            ],
        ];
    }
    if (!$entities) {
        return [];
    }

    $url = get_permalink();
    return [
        '@type'      => 'FAQPage',
        '@id'        => $url . '#faq',
        'url'        => $url,
        'inLanguage' => 'sr-RS',
        'isPartOf'   => ['@id' => home_url('/#website')],
        'about'      => ['@id' => home_url('/#organization')],
        'mainEntity' => $entities,
    ];
}

add_filter('wpseo_schema_graph', function ($graph) {
    if (frizer_is_faq_page() && ($faq = frizer_faq_schema())) {
        $graph[] = $faq;
    }
    return $graph;
});

add_action('wp_head', function () {
    if (defined('WPSEO_VERSION') || !frizer_is_faq_page() || !($faq = frizer_faq_schema())) {
        return;
    }
    $faq = array_merge(['@context' => 'https://schema.org'], $faq);
    echo '<script type="application/ld+json">' . wp_json_encode($faq, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>';
});
