<?php
/*
* Template name: main page
*/
?>

<?php get_header(); ?>

<main class="main">
	<?php
	get_template_part( 'template-parts/main/intro' );
	get_template_part( 'template-parts/main/ways' );
	get_template_part( 'template-parts/main/help' );
	get_template_part( 'template-parts/main/solutions' );
	get_template_part( 'template-parts/main/why' );
	get_template_part( 'template-parts/main/steps' );
	get_template_part( 'template-parts/main/dir' );
	get_template_part( 'template-parts/main/princip' );

	get_template_part( 'template-parts/team' );
	get_template_part( 'template-parts/portfolio' );
	get_template_part( 'template-parts/reviews' );
	get_template_part( 'template-parts/faq' );
	get_template_part( 'template-parts/consult' );
	?>
</main>

<?php get_footer(); ?>


