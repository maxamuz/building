<?php

/**
 * Custom CMB2 fields for Building theme
 */

/**
 * Register Theme Options Page
 */
add_action('cmb2_admin_init', 'building_register_theme_options_metabox');
function building_register_theme_options_metabox()
{
	/**
	 * Registers main options page of the theme
	 */
	$main_options = new_cmb2_box(array(
		'id'           => 'building_main_options_page',
		'title'        => esc_html__('Настройки темы', 'building'),
		'object_types' => array('options-page'),
		'option_key'   => 'building_options', // The option key and admin menu page slug.
		'icon_url'     => 'dashicons-admin-generic', // Menu icon. Only applicable if 'parent_slug' is left empty.
	));

	/**
	 * Hero Section Settings
	 */
	$main_options->add_field(array(
		'name' => esc_html__('Hero-блок', 'building'),
		'desc' => esc_html__('Настройки главной секции сайта', 'building'),
		'id'   => 'hero_section_title',
		'type' => 'title',
	));

	$main_options->add_field(array(
		'name' => esc_html__('Заголовок', 'building'),
		'id'   => 'hero_title',
		'type' => 'text',
		'default' => 'Строим комфортные кварталы для счастливой жизни',
	));

	$main_options->add_field(array(
		'name' => esc_html__('Подзаголовок', 'building'),
		'id'   => 'hero_subtitle',
		'type' => 'textarea_small',
		'default' => 'Ваш дом — ваша крепость. Надежность, комфорт и современная архитектура.',
	));

	$main_options->add_field(array(
		'name' => esc_html__('Текст кнопки', 'building'),
		'id'   => 'hero_btn_text',
		'type' => 'text',
		'default' => 'Записаться',
	));

	$main_options->add_field(array(
		'name' => esc_html__('Фоновое изображение', 'building'),
		'id'   => 'hero_bg',
		'type' => 'file',
		'options' => array(
			'url' => false,
		),
		'text'    => array(
			'add_upload_file_text' => 'Загрузить фото'
		),
	));
}

/**
 * Helper function to get an option from the options page
 *
 * @param  string $key     The option key to retrieve.
 * @param  mixed  $default The default value if the option is not set.
 * @return mixed           The option value.
 */
function building_get_option($key = '', $default = false)
{
	if (function_exists('cmb2_get_option')) {
		// Use cmb2_get_option as it passes through some filters.
		return cmb2_get_option('building_options', $key, $default);
	}

	// Fallback to get_option if CMB2 is not loaded yet.
	$opts = get_option('building_options', $default);

	$val = $default;

	if ('all' == $key) {
		$val = $opts;
	} elseif (is_array($opts) && array_key_exists($key, $opts) && false !== $opts[$key]) {
		$val = $opts[$key];
	}

	return $val;
}
