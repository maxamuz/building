<?php

/**
 * Building functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Building
 */

if (! defined('BUILDING_VERSION')) {
	define('BUILDING_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function building_setup()
{
	/*
	 * Make theme available for translation.
	 */
	load_theme_textdomain('building', get_template_directory() . '/languages');

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	/*
	 * Let WordPress manage the document title.
	 */
	add_theme_support('title-tag');

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 */
	add_theme_support('post-thumbnails');

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__('Primary', 'building'),
			'footer-menu' => esc_html__('Footer Menu', 'building'),
		)
	);

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	/**
	 * Add support for core custom logo.
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 180,
			'flex-width'  => false,
			'flex-height' => false,
			'header-text' => array('site-title', 'site-description'),
		)
	);
}
add_action('after_setup_theme', 'building_setup');

/**
 * Enqueue scripts and styles.
 */
function building_scripts()
{
	wp_enqueue_style('building-style', get_stylesheet_uri(), array(), BUILDING_VERSION);
	wp_enqueue_style('building-blocks', get_template_directory_uri() . '/assets/css/blocks.css', array(), BUILDING_VERSION);
	wp_enqueue_style('building-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap', array(), null);

	// Add Font Awesome for icons
	wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');

	// AOS - Animate On Scroll
	wp_enqueue_style('aos', 'https://unpkg.com/aos@2.3.1/dist/aos.css', array(), '2.3.1');
	wp_enqueue_script('aos', 'https://unpkg.com/aos@2.3.1/dist/aos.js', array(), '2.3.1', true);
	wp_add_inline_script('aos', 'AOS.init({ duration: 1000, once: true });');

	wp_enqueue_script('building-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), BUILDING_VERSION, true);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'building_scripts');

/**
 * Custom Post Types for Construction Site
 */
function building_register_cpts()
{
	// Projects CPT
	register_post_type('project', array(
		'labels' => array(
			'name' => __('Проекты', 'building'),
			'singular_name' => __('Проект', 'building'),
		),
		'public' => true,
		'has_archive' => true,
		'menu_icon' => 'dashicons-building',
		'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
		'rewrite' => array('slug' => 'projects'),
	));

	// Reviews CPT
	register_post_type('review', array(
		'labels' => array(
			'name' => __('Отзывы', 'building'),
			'singular_name' => __('Отзыв', 'building'),
		),
		'public' => true,
		'menu_icon' => 'dashicons-testimonial',
		'supports' => array('title', 'editor', 'thumbnail'),
	));
}
add_action('init', 'building_register_cpts');

/**
 * Register Widget Areas
 */
function building_widgets_init()
{
	register_sidebar(array(
		'name'          => esc_html__('Sidebar', 'building'),
		'id'            => 'sidebar-1',
		'description'   => esc_html__('Add widgets here.', 'building'),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	));
}
add_action('widgets_init', 'building_widgets_init');

/**
 * Include CMB2
 */
if (file_exists(get_template_directory() . '/cmb2/init.php')) {
	require_once get_template_directory() . '/cmb2/init.php';
}

/**
 * Custom CMB2 fields
 */
require get_template_directory() . '/inc/cmb2-fields.php';
