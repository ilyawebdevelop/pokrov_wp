<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package pokrov
 */

$pokrov_phone = pokrov_option( 'contacts_phone' );
$pokrov_email = pokrov_option( 'contacts_email' );

$pokrov_addresses = pokrov_option( 'footer_addresses' );
if ( ! is_array( $pokrov_addresses ) ) {
	$pokrov_addresses = array();
}

$pokrov_work_days  = pokrov_option( 'footer_work_days' );
$pokrov_work_hours = pokrov_option( 'footer_work_hours' );

$pokrov_copyright = pokrov_option( 'footer_copyright' );
$pokrov_company   = pokrov_option( 'footer_company' );
$pokrov_inn       = pokrov_option( 'footer_inn' );
$pokrov_ogrn      = pokrov_option( 'footer_ogrn' );

$pokrov_privacy_text = pokrov_option( 'footer_privacy_text' );
$pokrov_privacy_link = pokrov_option( 'footer_privacy_link' );
$pokrov_disclaimer   = pokrov_option( 'footer_disclaimer' );

$pokrov_dev_label = pokrov_option( 'footer_dev_label' );
$pokrov_dev_link  = pokrov_option( 'footer_dev_link' );
$pokrov_dev_logo  = (int) pokrov_option( 'footer_dev_logo' );
?>

	<!-- Footer -->
	<footer class="footer" id="footer">
		<div class="container">
			<div class="footerT">
				<div class="grid">
					<div class="col-12 col-lg-6">
						<div class="d-flex flex-column gap-10 gap-xxl-6">
							<?php if ( $pokrov_phone ) : ?>
								<a href="<?php echo esc_url( pokrov_tel_href( $pokrov_phone ) ); ?>"
									class="fz-18 fz-xxl-16 fw-medium text--white d-block w-fit"><?php echo esc_html( $pokrov_phone ); ?></a>
							<?php endif; ?>
							<?php if ( $pokrov_email ) : ?>
								<a href="mailto:<?php echo esc_attr( $pokrov_email ); ?>"
									class="fz-18 fz-xxl-16 fw-medium text--white d-block w-fit"><?php echo esc_html( $pokrov_email ); ?></a>
							<?php endif; ?>
						</div>
					</div>
					<div class="col-12 col-lg-6">
						<div class="grid">
							<div class="col-12 col-xl-6">
								<?php if ( ! empty( $pokrov_addresses ) ) : ?>
									<div class="footerAddress fz-18 fz-xxl-16 gap-10 gap-xxl-6 fw-medium">
										<ul>
											<?php foreach ( $pokrov_addresses as $pokrov_address ) : ?>
												<?php if ( ! empty( $pokrov_address['address'] ) ) : ?>
													<li><?php echo esc_html( $pokrov_address['address'] ); ?></li>
												<?php endif; ?>
											<?php endforeach; ?>
										</ul>
									</div>
								<?php endif; ?>
							</div>
							<div class="col-12 col-xl-6">
								<div
									class="fz-18 fz-xxl-16 fw-medium text--white d-flex flex-column align-start align-xl-end gap-10 gap-xxl-6">
									<span><?php echo esc_html( $pokrov_work_days ); ?></span>
									<span><?php echo esc_html( $pokrov_work_hours ); ?></span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="footerB">
				<div class="grid">
					<div class="col-12 d-block d-lg-none">
						<div class="d-flex flex-column gap-24">
							<?php if ( $pokrov_privacy_text ) : ?>
								<a class="text--white fz-14 underline" href="<?php echo esc_url( $pokrov_privacy_link ); ?>"><?php echo esc_html( $pokrov_privacy_text ); ?></a>
							<?php endif; ?>
							<span class="text--white-50 fz-14"><?php echo esc_html( $pokrov_disclaimer ); ?></span>

						</div>
					</div>
					<div class="col-12 col-lg-6">
						<div class="grid">
							<div class="col-12 col-xl-6">
								<div class="d-flex flex-column text--white-50 fz-14 gap-6">
									<span><?php echo esc_html( $pokrov_copyright ); ?></span>
									<span><?php echo esc_html( $pokrov_company ); ?></span>
								</div>
							</div>
							<div class="col-12 col-xl-6">
								<div class="d-flex flex-column text--white-50 fz-14 gap-6">
									<span><?php echo esc_html( $pokrov_inn ); ?></span>
									<span><?php echo esc_html( $pokrov_ogrn ); ?></span>
								</div>
							</div>
						</div>

					</div>
					<div class="col-12 col-lg-6">
						<div class="grid">
							<div class="col-12 col-xl-6 d-none d-lg-block">
								<div class="d-flex flex-column gap-6">
									<span class="text--white-50 fz-14"><?php echo esc_html( $pokrov_disclaimer ); ?></span>
									<?php if ( $pokrov_privacy_text ) : ?>
										<a class="text--white fz-14 underline" href="<?php echo esc_url( $pokrov_privacy_link ); ?>"><?php echo esc_html( $pokrov_privacy_text ); ?></a>
									<?php endif; ?>
								</div>
							</div>
							<div class="col-12 col-xl-6">
								<div class="d-flex flex-row flex-lg-column align-center align-lg-start align-xl-end gap-10 gap-xxl-6">
									<span class="text--white-50 fw-medium fz-18 fz-xxl-16 fz-lg-14"><?php echo esc_html( $pokrov_dev_label ); ?></span>
									<a class="footerDevelop" href="<?php echo esc_url( $pokrov_dev_link ); ?>" target="_blank" rel="nofollow">
										<?php
										if ( $pokrov_dev_logo ) {
											echo pokrov_image( $pokrov_dev_logo, 'full', array( 'alt' => 'logo' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
										}
										?>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</footer>

	<?php get_template_part( 'template-parts/modal' ); ?>
</div><!-- .wrapper -->

<?php wp_footer(); ?>

</body>
</html>
