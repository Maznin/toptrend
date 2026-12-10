<?php
// Fields and the matching FAQPage schema: functions/faq.php. Read by key, so a block saved
// before its form loaded still gets the starting questions.
$title = get_field('field_frizer_faq_title');
$items = frizer_faq_clean_items(get_field('field_frizer_faq_items'));

if (!$items) {
	return;
}
?>

<section class="faq section-padding" id="cesta-pitanja">
	<div class="container faq__inner">
		<?php if ($title) : ?>
			<h2 class="section-title"><?php echo esc_html($title); ?></h2>
		<?php endif; ?>
		<dl class="faq__list">
			<?php foreach ($items as $item) : ?>
				<div class="faq__item">
					<dt class="faq__question"><?php echo esc_html($item['q']); ?></dt>
					<dd class="faq__answer"><?php echo $item['a']; // Sanitized in frizer_faq_clean_items() ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>
