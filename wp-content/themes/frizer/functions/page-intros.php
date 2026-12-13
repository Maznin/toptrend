<?php

/**
 * Short intro texts on the price-list and gallery pages (SEO: "muški/ženski frizer Niš").
 * Keyed by page slug, like related-links.php. Called at the start of the pricing-table block
 * and under the title of the filtering-gallery block.
 * Each entry is a list of paragraphs; simple inline HTML (links, <strong>) is allowed.
 */
function frizer_page_intros() {
    $booking = esc_url(home_url('/zakazivanje/'));
    $contact = esc_url(home_url('/kontakt/'));

    return [
        'muske-usluge' => [
            'Muški frizer u centru Niša, u Jugovićevoj 1. Šišamo klasično, mašinicom i na fade, brijemo, oblikujemo i farbamo bradu, a radimo i farbanje kose i tretmane protiv peruti i opadanja kose.',
            sprintf(
                'Cene svih muških usluga su ispod. Termin možete <a href="%s">zakazati online</a>: kliknite „Zakaži“ pored usluge i izaberite slobodan termin. Radimo radnim danima od 9:30 do 20:00 i subotom od 9:00 do 16:00, nedeljom ne radimo.',
                $booking
            ),
        ],
        'zenske-usluge' => [
            'Ženski frizer u centru Niša, u Jugovićevoj 1. Radimo žensko šišanje i feniranje, farbanje, izvlačenje pramenova, balejaž i šatiranje, minival i mokre lokne, svečane frizure i punđe, kao i negu i botoks kose.',
            sprintf(
                'Cene svih ženskih usluga su ispod; kod nekih usluga cena zavisi od dužine kose. Termin možete <a href="%s">zakazati online</a> ili nas <a href="%s">pozovite</a>. Radimo radnim danima od 9:30 do 20:00 i subotom od 9:00 do 16:00, nedeljom ne radimo.',
                $booking,
                $contact
            ),
        ],
        'muske-frizure' => [
            sprintf(
                'Muške frizure iz našeg salona u centru Niša: fade i podšišane strane, šare urezane mašinicom, kovrdžava kosa sa fade prelazom i klasične frizure sa razdeljkom. Termin za muško šišanje možete <a href="%s">zakazati online</a>.',
                $booking
            ),
        ],
        'zenske-frizure' => [
            sprintf(
                'Ženske frizure iz našeg salona u centru Niša: kratko i stepenasto šišanje, farbanje, kovrdže i minival, feniranje i talasi. Termin možete <a href="%s">zakazati online</a> ili nas <a href="%s">pozovite</a>.',
                $booking,
                $contact
            ),
        ],
    ];
}

/**
 * Outputs the intro for the current page, if it has one.
 */
function frizer_page_intro() {
    $post_id = get_the_ID();
    if (!$post_id) {
        return;
    }

    $intros = frizer_page_intros();
    $slug   = get_post_field('post_name', $post_id);
    if (empty($intros[$slug])) {
        return;
    }
    ?>
    <div class="page-intro">
        <?php foreach ($intros[$slug] as $paragraph) : ?>
            <p><?php echo wp_kses($paragraph, ['a' => ['href' => []], 'strong' => []]); ?></p>
        <?php endforeach; ?>
    </div>
    <?php
}
