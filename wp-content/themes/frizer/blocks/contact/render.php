<?php
$data = get_field('contact_info', 'options');
$address = $data['address'] ?? '';
$phones = $data['phones'] ?? '';
$email = $data['email'] ?? '';
?>

<section class="contact section-padding">
	<div class="container contact__inner">
		<div class="contact__info">
			<span class="section-subtitle">
				<?php _e('Kontakt', 'frizer') ?>
			</span>
			<h2 class="section-title working-hours__title">
				Kontaktirajte nas ili rezervišite
			</h2>
			<div class="contact__info__items">
				<?php if (!empty($phones)): ?>
					<?php foreach ($phones as $phone): ?>
					<div class="contact__info__item contact__info__item--phone">
						<div>
							<div class="label"><?php _e('Pozovite nas', 'frizer'); ?></div>
							<div class="value"><a href="<?php echo esc_url($phone['phone']['url']); ?>"><?php echo esc_html($phone['phone']['title']); ?></a></div>
						</div>
					</div>
					<?php endforeach; ?>
				<?php endif; ?>

				<?php
				if (!empty($email)):
				?>
					<div class="contact__info__item contact__info__item--email">
						<div>
							<div class="label"><?php _e('Email', 'frizer'); ?></div>
							<div class="value"><a href="<?php echo esc_url($email['url']); ?>"><?php echo esc_html($email['title']); ?></a></div>
						</div>
					</div>
				<?php endif; ?>

				<?php
				if (!empty($address)):
				?>
					<div class="contact__info__item contact__info__item--address">
						<div>
							<div class="label"><?php _e('Adresa', 'frizer'); ?></div>
							<div class="value"><a href="<?php echo esc_url($address['url']); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($address['title']); ?></a></div>
						</div>
					</div>
				<?php endif; ?>

				<div class="contact__info__item contact__info__item--hours">
					<div>
						<div class="label"><?php _e('Radno vreme', 'frizer'); ?></div>
						<div class="value value--text"><?php echo esc_html(frizer_hours_text()); ?></div>
					</div>
				</div>

				<div class="contact__info__item contact__info__item--booking">
					<div>
						<div class="label"><?php _e('Zakazivanje', 'frizer'); ?></div>
						<div class="value value--text">
							<a href="<?php echo esc_url(frizer_booking_url()); ?>"><?php _e('Muške usluge zakažite online', 'frizer'); ?></a>.
							<?php _e('Ženske usluge zakazujete telefonom.', 'frizer'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="contact__form">
			<?php echo do_shortcode('[contact-form-7 id="5700adc" title="Kontakt Forma"]'); ?>
		</div>
	</div>
</section>

<?php frizer_page_faq(); ?>
