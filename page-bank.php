<?php
/*
* Template name: Банкротство
*/
?>

<?php get_header(); ?>

<main class="main">
	<?php
	get_template_part( 'template-parts/bankrot/intro' );
	get_template_part( 'template-parts/bankrot/help' );
	get_template_part( 'template-parts/bankrot/problems' );
	get_template_part( 'template-parts/bankrot/why' );
	get_template_part( 'template-parts/bankrot/steps' );
	get_template_part( 'template-parts/bankrot/procedure' );
	get_template_part( 'template-parts/bankrot/stress' );


	get_template_part( 'template-parts/team' );
	get_template_part( 'template-parts/portfolio' );
	get_template_part( 'template-parts/reviews' );
	get_template_part( 'template-parts/faq' );
	get_template_part( 'template-parts/consult' );
	?>
</main>

<?php get_footer(); ?>
