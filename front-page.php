<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package TwentyTwentySix
 */

get_header();
?>
	
	<main
		id="primary"
		class="site-main bg-slate-800"
		style="
			background-image: url('<?php echo esc_url( get_template_directory_uri() . '/ui/bg-galaxy-2.jpg' ); ?>');
			background-attachment: fixed;
			background-size: cover;
			background-position: center;
			background-repeat: no-repeat;
			background-blend-mode: color-burn;
		"
	>
		<?php get_template_part( 'template-parts/front-page-hero' ); ?>
		
		<?php get_template_part( 'template-parts/front-page-hero-signature' ); ?>

		<?php get_template_part( 'template-parts/front-page-nodal' ); ?>

		<?php get_template_part( 'template-parts/front-page-nfhs' ); ?>

		<?php get_template_part( 'template-parts/front-page-additional-work' ); ?>

		<?php get_template_part( 'template-parts/front-page-bio' ); ?>

		<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', 'page' );

			// If comments are open or we have at least one comment, load up the comment template.
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;

		endwhile; // End of the loop.
		?>
	</main><!-- #main -->

<?php
get_sidebar();
get_footer();
