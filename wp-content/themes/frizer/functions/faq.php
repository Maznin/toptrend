<?php

/**
 * FAQ block (blocks/faq): its ACF fields, the starting questions and the matching FAQPage schema.
 * Also the opening hours text shown in the contact block.
 *
 * The questions are edited in the block on the Kontakt page. The ones below only fill a newly
 * added block. Opening hours are also hardcoded in functions/setup.php (schema),
 * blocks/working-hours and functions/page-intros.php: keep them in step.
 */

function frizer_hours_text() {
    return 'Radnim danima (ponedeljak–petak) od 9:30 do 20:00, subotom od 9:00 do 16:00. Nedeljom ne radimo.';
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
 * Questions and answers a newly added FAQ block starts with.
 *
 * Only facts already published on the site go here. Owner-dependent answers (payment by card,
 * walk-ins, service durations) are left out on purpose: don't guess them.
 */
function frizer_faq_default_items() {
    $booking = esc_url(frizer_booking_url());
    $men     = esc_url(home_url('/muske-usluge/'));
    $women   = esc_url(home_url('/zenske-usluge/'));
    $phones  = frizer_phones_text();
    $by_phone = $phones ? 'da nas pozovete na ' . $phones : 'da nas pozovete telefonom';

    $items = [];

    $items[] = [
        'q' => 'Kako mogu da zakažem termin?',
        'a' => sprintf(
            'Muške i ženske usluge možete <a href="%s">zakazati online</a>: izaberete uslugu i slobodan termin. Možete i %s.',
            $booking,
            $by_phone
        ),
    ];

    $items[] = [
        'q' => 'Koje je radno vreme salona?',
        'a' => frizer_hours_text(),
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

    return $items;
}

/** The block's fields, defined in code so they deploy with the theme. */
add_action('acf/include_fields', function () {
    acf_add_local_field_group([
        'key'      => 'group_frizer_faq',
        'title'    => 'FAQ',
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/faq']]],
        'fields'   => [
            [
                'key'           => 'field_frizer_faq_title',
                'name'          => 'faq_title',
                'label'         => 'Naslov',
                'type'          => 'text',
                'default_value' => 'Česta pitanja',
            ],
            [
                'key'          => 'field_frizer_faq_items',
                'name'         => 'faq_items',
                'label'        => 'Pitanja i odgovori',
                'type'         => 'repeater',
                'layout'       => 'block',
                'min'          => 1,
                'button_label' => 'Dodaj pitanje',
                'collapsed'    => 'field_frizer_faq_question',
                'sub_fields'   => [
                    [
                        'key'   => 'field_frizer_faq_question',
                        'name'  => 'question',
                        'label' => 'Pitanje',
                        'type'  => 'text',
                    ],
                    [
                        'key'          => 'field_frizer_faq_answer',
                        'name'         => 'answer',
                        'label'        => 'Odgovor',
                        'type'         => 'wysiwyg',
                        'toolbar'      => 'basic',
                        'media_upload' => 0,
                    ],
                ],
            ],
        ],
    ]);
});

/** Fill a newly added block (no saved rows yet) with the starting questions. */
add_filter('acf/load_value/key=field_frizer_faq_items', function ($value) {
    if (!empty($value)) {
        return $value;
    }
    return array_map(function ($item) {
        return [
            'field_frizer_faq_question' => $item['q'],
            'field_frizer_faq_answer'   => $item['a'],
        ];
    }, frizer_faq_default_items());
}, 20);

/**
 * Repeater rows as ['q' => plain text, 'a' => safe HTML], without half-filled rows. Used by both
 * the block and the schema, so they always match.
 */
function frizer_faq_clean_items($rows) {
    $allowed = [
        'a'      => ['href' => [], 'target' => [], 'rel' => []],
        'p'      => [],
        'br'     => [],
        'strong' => [],
        'em'     => [],
        'ul'     => [],
        'ol'     => [],
        'li'     => [],
    ];

    $items = [];
    foreach (is_array($rows) ? $rows : [] as $row) {
        $question = trim(wp_strip_all_tags($row['question'] ?? ''));
        $answer   = trim(wp_kses($row['answer'] ?? '', $allowed));
        if ($question !== '' && trim(wp_strip_all_tags($answer)) !== '') {
            $items[] = ['q' => $question, 'a' => $answer];
        }
    }
    return $items;
}

/** Items of the FAQ block on the current page, or [] when the page has none. */
function frizer_page_faq_items() {
    $post = is_singular() ? get_queried_object() : null;
    if (!$post instanceof WP_Post || !function_exists('acf_setup_meta') || !has_block('acf/faq', $post)) {
        return [];
    }

    $blocks = parse_blocks($post->post_content);
    while ($blocks) {
        $block = array_shift($blocks);
        if ($block['blockName'] === 'acf/faq') {
            $id = 'block_frizer_faq_schema';
            acf_setup_meta($block['attrs']['data'] ?? [], $id, true);
            $items = frizer_faq_clean_items(get_field('field_frizer_faq_items'));
            acf_reset_meta($id);
            return $items;
        }
        $blocks = array_merge($blocks, $block['innerBlocks']);
    }
    return [];
}

/**
 * FAQPage schema with the same questions and answers as the visible FAQ, added to Yoast's graph
 * (or as a standalone block without Yoast).
 */
function frizer_faq_schema() {
    $entities = [];
    foreach (frizer_page_faq_items() as $item) {
        $entities[] = [
            '@type'          => 'Question',
            'name'           => $item['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => $item['a'],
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
    if ($faq = frizer_faq_schema()) {
        $graph[] = $faq;
    }
    return $graph;
});

add_action('wp_head', function () {
    if (defined('WPSEO_VERSION') || !($faq = frizer_faq_schema())) {
        return;
    }
    $faq = array_merge(['@context' => 'https://schema.org'], $faq);
    echo '<script type="application/ld+json">' . wp_json_encode($faq, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>';
});
