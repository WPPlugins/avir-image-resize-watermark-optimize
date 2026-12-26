<?php
/**
 * Plugin Name: AVIR Image Watermark, Resize & Optimize
 * Description: Automatically add text or logo watermarks, resize and compress images, generate alt text, and improve responsive image presentation.
 * Version:     1.5.2
 * Author URI:  https://avirmedia.com
 * Requires at least: 4.9
 * Requires PHP: 7.0
 * Text Domain: avir-image-resize-watermark-optimize
 * Author:      Avir Media
 * License:     GPLv2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * This program is free software; you can redistribute it and/or modify it under the terms of the GNU
 * General Public License version 2, as published by the Free Software Foundation. You may NOT assume
 * that you can use any other version of the GPL.
 *
 * This program is distributed in the hope that it will be useful, but without any warranty, including
 * the implied warranty of merchantability or an application for any specific purpose.
*/

if (!defined('ABSPATH')) exit;

// Existing options remain unchanged. No other plugin is activated, deactivated or managed.
require_once __DIR__.'/includes/filename-normalization.php';

// IDENTITY
define('AVIR_RNW_PLG_VERSION',			'1.5.2');
define('AVIR_RNW_PLG_DEBUG',			false); // Show Errors above layout overlay
define('AVIR_RNW_PLUGIN_TITLE',			'AVIR Image Watermark, Resize & Optimize');
define('AVIR_RNW_PLUGIN_MENU_NAME',		'AVIR Image Tools');
define('AVIR_RNW_PLUGIN_DESCR',			'Automatic image watermarking, resizing, compression and responsive image presentation');

// Preload
define('AVIR_RNW_PLUGIN_FILEPATH',		plugin_basename(__FILE__));
define('AVIR_RNW_PLUGIN_ROOTPATH',		__DIR__.DIRECTORY_SEPARATOR);
define('AVIR_RNW_AUTHOR_ID',			'Avir Media');
require_once(AVIR_RNW_PLUGIN_ROOTPATH.'includes/func_top.php');
$avir_rnw_features_dyn_image_sizes=intval(avir_rnw_get_option_logic('avir_features_dyn_image_sizes',1));
$avir_rnw_tweaks_rem_post_captns=intval(avir_rnw_get_option_logic('avir_tweaks_rem_post_captns',1));

// Menu hooks
add_action("admin_menu", 								'avir_rnw_add_settings_menu_item');
add_filter('plugin_action_links_'.AVIR_RNW_PLUGIN_FILEPATH, 'avir_rnw_plugin_action_links');

// Feature actions
add_action('admin_enqueue_scripts', 				'avir_rnw_admin_preload');
add_action('add_attachment','avir_rnw_capture_attachment_filename',5);
add_action('add_attachment','avir_rnw_filename_attachment_title');
add_filter('wp_handle_upload_prefilter','avir_rnw_capture_upload_name',8);
add_filter('wp_handle_sideload_prefilter','avir_rnw_capture_upload_name',8);
add_filter('wp_handle_upload','avir_rnw_capture_saved_name',10,2);
add_filter('wp_generate_attachment_metadata',		'avir_rnw_process_upload',10,2);
add_action('wp_enqueue_scripts',					'avir_rnw_frontend_preload');
add_action('wp_enqueue_scripts','avir_rnw_frontend_dynamic_elements',20);

	

// Optional normalization applies to verified image uploads only.
if (get_option('avir_normalize_image_filenames')) {
    add_filter('wp_handle_upload_prefilter', 'avir_rnw_normalize_upload');
    add_filter('wp_handle_sideload_prefilter', 'avir_rnw_normalize_upload');
}

// Classic editor integration
if ($avir_rnw_features_dyn_image_sizes) {
	add_filter('image_send_to_editor', 				'avir_rnw_html_modify_image_insertion_in_editor',30,8);
	add_shortcode(AVIR_RNW_IR_SH_CLEARFLO, 'avir_rnw_clear_float_shortcode');
    // Read old standalone content markers without registering a competing shortcode.
    add_filter('the_content','avir_rnw_render_legacy_clear_float',9);
}

// Admin integration
if (is_admin()) {
	$avir_rnw_admin_option_1=intval(avir_rnw_get_option_logic('avir_features_image_lightbox',1)); 
	$avir_rnw_admin_option_2=intval(avir_rnw_get_option_logic('avir_tweaks_clear_float_tags',1));
	$avir_rnw_admin_option_3=intval(avir_rnw_get_option_logic('avir_features_show_media_ids',1));
	if ($avir_rnw_admin_option_1 or $avir_rnw_admin_option_2 or (avir_rnw_editor_enabled() && $avir_rnw_features_dyn_image_sizes)) {
		$avir_layout_url=avir_rnw_layout_url();
		if ($avir_layout_url) add_editor_style($avir_layout_url);
		else add_filter('tiny_mce_before_init',function($init) {
			$init['content_style']=(isset($init['content_style']) ? $init['content_style'].' ' : '').avir_rnw_current_layout_css();
			return $init;
		});
	}
	if ($avir_rnw_admin_option_3) {
		add_filter('manage_media_columns',			'avir_rnw_wp_medialib_get_media_id');
		add_filter('manage_media_custom_column', 	'avir_rnw_wp_medialib_inject_custom_column', 10, 2 );
		add_action('admin_enqueue_scripts', 'avir_rnw_wp_medialib_custom_column_css' );
		add_filter('manage_media_columns', 			'avir_rnw_wp_medialib_change_column_order');
	}
	
// Frontend content processing
} else {
	add_filter('the_content', 						'avir_rnw_modify_post_image_attributes_on_post_render',20);
	if (get_option('avir_tweaks_content_clearance')) add_filter('the_content', 'avir_rnw_html_finalize_content_output_on_post_render',30);
	if ($avir_rnw_features_dyn_image_sizes or $avir_rnw_tweaks_rem_post_captns) {
		add_filter('img_caption_shortcode', 		'avir_rnw_modify_post_image_attr_with_caps_on_post_render',10,3);
	}
}
?>