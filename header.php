<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package pokrov
 */

$pokrov_header_variant = is_singular() ? pokrov_post_meta( 'page_header_variant', 'auto' ) : 'auto';
if ( 'auto' === $pokrov_header_variant ) {
	$pokrov_header_variant = is_front_page() ? 'default' : 'white';
}

$pokrov_header_class    = 'header';
$pokrov_logo_option_key = 'header_logo_white';

if ( 'white' === $pokrov_header_variant ) {
	$pokrov_header_class   .= ' header--black bg--white header--pb';
	$pokrov_logo_option_key = 'header_logo_black';
} elseif ( 'black' === $pokrov_header_variant ) {
	$pokrov_header_class   .= ' header--black';
	$pokrov_logo_option_key = 'header_logo_black';
}

$pokrov_logo_id      = (int) pokrov_option( $pokrov_logo_option_key );
$pokrov_favicon_id   = (int) pokrov_option( 'site_favicon' );
$pokrov_phone        = pokrov_option( 'contacts_phone' );
$pokrov_consult_text = pokrov_option( 'header_consult_text' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php if ( $pokrov_favicon_id ) : ?>
		<link rel="icon" type="image/png" href="<?php echo esc_url( (string) wp_get_attachment_image_url( $pokrov_favicon_id, 'full' ) ); ?>">
	<?php endif; ?>

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="wrapper">
	<!-- Header -->
	<header class="<?php echo esc_attr( $pokrov_header_class ); ?>" id="header">
		<div class="headerT">
			<div class="container">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="headerLogo">
					<?php
					if ( $pokrov_logo_id ) {
						echo pokrov_image( $pokrov_logo_id, 'full', array( 'alt' => 'logo' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</a>
			</div>
		</div>
		<div class="headerB">
			<div class="container">
				<div class="headerBW">
					<div class="headerBL">

						<div class="hamburger" id="toggle" role="button" tabindex="0" aria-label="<?php esc_attr_e( 'Открыть меню', 'pokrov' ); ?>" aria-expanded="false"
							aria-controls="headerNav">
							<div class="top-bun"></div>
							<div class="meat"></div>
							<div class="bottom-bun"></div>
						</div><!-- /Hamburger Menu -->

						<nav class="headerNav" id="headerNav">
							<div class="headerNavInner">
								<?php
								wp_nav_menu(
									array(
										'theme_location' => 'header',
										'container'      => false,
										'items_wrap'     => '<ul>%3$s</ul>',
										'depth'          => 1,
										'fallback_cb'    => 'pokrov_header_menu_fallback',
									)
								);
								?>

								<div class="headerBR">
									<?php if ( $pokrov_phone ) : ?>
										<a href="<?php echo esc_url( pokrov_tel_href( $pokrov_phone ) ); ?>" class="headerPhone">
											<?php echo esc_html( $pokrov_phone ); ?>
										</a>
									<?php endif; ?>
									<button class="headerConsBtn" type="button" data-fancybox data-src="#modalOrder">
										<svg>
											<use xlink:href="<?php echo esc_url( pokrov_asset( 'img/icons/icons.svg' ) . '#plus' ); ?>"></use>
										</svg>
										<span><?php echo esc_html( $pokrov_consult_text ); ?></span>
									</button>
								</div>
							</div>
						</nav>

					</div>

				</div>
			</div>
		</div>
	</header>
