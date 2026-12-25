<?php
/*
* Template name: О компании
*/
?>

<?php get_header(); ?>

<main class="main">
	<?php
	get_template_part( 'template-parts/about/intro' );
	get_template_part( 'template-parts/main/dir' );
	get_template_part( 'template-parts/about/steps' );
	get_template_part( 'template-parts/main/why' );

	get_template_part( 'template-parts/team' );

	get_template_part( 'template-parts/about/gal' );
	get_template_part( 'template-parts/about/media' );
	get_template_part( 'template-parts/about/think' );
	get_template_part( 'template-parts/about/doc' );

	get_template_part( 'template-parts/consult' );
	?>
</main>

<?php get_footer(); ?>
