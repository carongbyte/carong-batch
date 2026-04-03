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

<div class="cr:container cr:mx-auto cr:max-w-265 cr:my-16">
	<div class="cr:grid cr:grid-cols-1 cr:md:grid-cols-10 cr:gap-4">
		<div class="cr:col-span-7">
			<div></div>
			<ul class="cr:list-none cr:p-0 cr:m-0 cr:grid cr:grid-cols-1 cr:gap-3">
				<li>
					<div class="cr:grid cr:grid-cols-14 cr:shadow-lg cr:group cr:hover:-translate-x-2 cr:transition-all cr:duration-300">
						<div class="cr:col-span-5 cr:relative cr:aspect-video cr:h-full cr:w-auto cr:rounded-l-lg cr:bg-black/25 cr:overflow-hidden">
							<img src="https://www.gwigwi.com/wp-content/uploads/2024/11/Jigokuraku_Season_2_Hingga_Kini_Belum_Ada_Informasi_Lanjutan_6730eb13138e9.jpg"
								class="cr:absolute cr:left-0 cr:top-0 cr:w-full cr:h-auto">
							<span
								class="
							cr:block cr:absolute cr:left-0 cr:top-0 cr:opacity-0
							cr:transition-all cr:transition-discrete cr:group-hover:opacity-100
							cr:duration-500 cr:m-2 cr:bg-blue-500/60 cr:px-2 cr:rounded-lg
							cr:py-1.5 cr:ease-in-out cr:text-white cr:text-xs">TV Series</span>

							<span
								class="
							cr:flex cr:absolute cr:right-0 cr:bottom-0 cr:opacity-0
							cr:transition-all cr:transition-discrete cr:group-hover:opacity-100
							cr:duration-500 cr:m-2 cr:bg-gray-800/60 cr:px-2 cr:rounded-lg
							cr:py-1.5 cr:ease-in-out cr:text-white cr:text-xs cr:items-center"><span class="material-symbols-outlined cr:text-sm! cr:leading-0! cr:mr-2 cr:text-amber-400">star_rate</span> 8.9</span>
						</div>
						<div class="cr:col-span-9 cr:relative cr:bg-white cr:rounded-r-lg cr:overflow-hidden cr:p-2">
							<div class="cr:text-xs cr:font-semibold">
								<ul class="cr:list-none cr:p-0 cr:m-0">
									<li class="cr:inline-block cr:text-blue-400">Action, </li>
									<li class="cr:inline-block cr:text-blue-400">Adventure, </li>
									<li class="cr:inline-block cr:text-blue-400">Fantasy</li>
								</ul>
							</div>
							<div class="cr:text-lg cr:mt-2 cr:truncate">
								<h2 class="cr:inline cr:p-0 cr:m-0 cr:font-bold cr:text-gray-600">Lorem ipsum dolor sit amet Subtitle Indonesia Season 1 Episode 1</h2>
							</div>
							<div class="cr:text-sm cr:mt-2 cr:line-clamp-2 cr:text-justify">
								<p class="cr:inline cr:text-xs cr:text-gray-400">Demon Lord Rimuru's dream of creating an alliance between humans and monsters takes a step closer to being realized. As Tempest continues to prosper, Granville Rozzo and his granddaughter, Maribel Rozzo, clash with Demon Lord Rimuru over their plan to protect mankind by ruling over them. Meanwhile, in El Dorado, Demon Lord Leon works toward goals of his own. The awakening of a new Hero draws near!</p>
							</div>
							<div class="cr:absolute cr:left-0 cr:bottom-0 cr:w-full cr:p-2 cr:text-xs cr:flex cr:items-center cr:justify-between">
								<span class="cr:flex cr:items-center cr:text-indigo-500 cr:font-bold"><span class="material-symbols-outlined cr:text-lg! cr:leading-0! cr:mr-2!">nest_clock_farsight_analog</span> 15-08-2025</span>
								<span class="cr:flex cr:items-center cr:text-indigo-500 cr:font-bold"><span class="material-symbols-outlined cr:text-lg! cr:leading-0! cr:mr-2!">person</span> Admin</span>
							</div>
						</div>
					</div>
				</li>
			</ul>
		</div>
		<div class="cr:col-span-3">
			<div class="cr:bg-blue-500 cr:text-white cr:text-lg cr:p-4 cr:rounded-lg">Sidebar</div>
		</div>
	</div>
</div>

<?php
get_sidebar();
get_footer();
