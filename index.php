<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Building
 */

get_header();
?>

<main id="primary" class="site-main">

	<?php
	if ( is_front_page() ) :
		// Display all requested blocks for the building company homepage
		$blocks = array(
			'hero',
			'about',
			'projects',
			'apartment-selection',
			'construction-progress',
			'advantages',
			'mortgage-calculator',
			'3d-tours',
			'documents',
			'reviews',
			'promotions',
			'blog',
			'contacts',
			'social-responsibility',
		);

		foreach ( $blocks as $block ) {
			get_template_part( 'template-parts/blocks/block', $block );
		}

	else :
		// Default loop for other pages
		if ( have_posts() ) :

			if ( is_home() && ! is_front_page() ) :
				?>
				<header>
					<h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
				</header>
				<?php
			endif;

			/* Start the Loop */
			while ( have_posts() ) :
				the_post();

				get_template_part( 'template-parts/content', get_post_type() );

			endwhile;

			the_posts_navigation();

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
	endif;
	?>

</main><!-- #main -->

<?php
get_sidebar();
get_footer();
