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
 * @package Carong_Batch
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php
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

				/*
				 * Include the Post-Type-specific template for the content.
				 * If you want to override this in a child theme, then include a file
				 * called content-___.php (where ___ is the Post Type name) and that will be used instead.
				 */
				get_template_part( 'template-parts/content', get_post_type() );

			endwhile;

			the_posts_navigation();

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>

	</main><!-- #main -->

	<div class="cr:container cr:mx-auto cr:max-w-225 cr:my-16">
		<ul class="cr:list-none cr:p-0 cr:m-0 cr:grid cr:grid-cols-1 cr:gap-2">
			<li>
				<div class="cr:grid cr:grid-cols-12 cr:shadow-lg cr:group cr:hover:-translate-y-2 cr:transition-all cr:duration-300">
					<div class="cr:col-span-4 cr:relative cr:aspect-video cr:h-full cr:w-auto cr:rounded-l-lg cr:bg-black/25 cr:overflow-hidden">
						<img src="https://www.gwigwi.com/wp-content/uploads/2024/11/Jigokuraku_Season_2_Hingga_Kini_Belum_Ada_Informasi_Lanjutan_6730eb13138e9.jpg"
						class="cr:absolute cr:left-0 cr:top-0 cr:w-full cr:h-auto">
						<span
							class="
							cr:block cr:absolute cr:left-0 cr:top-0 cr:opacity-0
							cr:transition-all cr:transition-discrete cr:group-hover:opacity-100
							cr:duration-500 cr:m-2 cr:bg-blue-500 cr:px-2 cr:rounded-lg
							cr:py-1.5 cr:ease-in-out cr:text-white cr:text-xs">TV Series</span>
					</div>
					<div class="cr:col-span-8 cr:bg-white cr:rounded-r-lg cr:overflow-hidden"></div>
				</div>
			</li>
			<li class="cr:bg-amber-500 cr:p-4 cr:rounded-sm">Test</li>
			<li class="cr:bg-amber-500 cr:p-4 cr:rounded-sm">Test</li>
		</ul>
	</div>

<?php
get_sidebar();
get_footer();
