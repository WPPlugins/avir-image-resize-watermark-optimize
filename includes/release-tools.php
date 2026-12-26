<?php
if (!defined('ABSPATH')) exit;

// The previous release used one switch for both metadata fields. Preserve enabled features on upgrade.
function avir_rnw_metadata_upgrade() {
    if (get_option('avir_rnw_metadata_schema')==='1') return;
    add_option('avir_title_from_filename',(int)(bool)get_option('avir_alt_from_filename'));
    add_option('avir_metadata_case','preserve');
    add_option('avir_alt_exact_affixes',0);
    add_option('avir_rnw_editor_tools',0);
    update_option('avir_rnw_metadata_schema','1',false);
}
add_action('init','avir_rnw_metadata_upgrade',1);

// Keep the original client name in request memory until core creates its attachment.
function avir_rnw_capture_upload_name($file) {
    unset($GLOBALS['avir_rnw_pending_upload_name']);
    if ((!get_option('avir_alt_from_filename') && !get_option('avir_title_from_filename')) || !is_array($file) || !empty($file['error']) || empty($file['name']) || empty($file['tmp_name']) || !is_string($file['name']) || !is_string($file['tmp_name'])) return $file;
    if (!is_file($file['tmp_name']) || !wp_get_image_mime($file['tmp_name'])) return $file;
    $name=wp_basename(str_replace('\\','/',$file['name']));
    if (strlen($name)<=1024 && preg_match('//u',$name)) $GLOBALS['avir_rnw_pending_upload_name']=$name;
    return $file;
}
function avir_rnw_capture_saved_name($upload,$context='upload') {
    $original=isset($GLOBALS['avir_rnw_pending_upload_name'])?$GLOBALS['avir_rnw_pending_upload_name']:null;
    unset($GLOBALS['avir_rnw_pending_upload_name']);
    if ($original && is_array($upload) && !empty($upload['file']) && !empty($upload['type']) && strpos($upload['type'],'image/')===0 && avir_rnw_is_local_file($upload['file'])) {
        $candidate=sanitize_file_name($original);
        if (get_option('avir_normalize_image_filenames')) $candidate=sanitize_file_name(avir_rnw_normalize_name($original));
        $expected=pathinfo($candidate,PATHINFO_FILENAME); $actual=pathinfo($upload['file'],PATHINFO_FILENAME);
        if ($expected!=='' && (strcasecmp($expected,$actual)===0 || preg_match('/\A'.preg_quote($expected,'/').'-[0-9]+\z/iD',$actual))) $GLOBALS['avir_rnw_uploaded_names'][realpath($upload['file'])]=$original;
    }
    return $upload;
}
function avir_rnw_capture_attachment_filename($id) {
    if (!wp_attachment_is_image($id)) return;
    $path=get_attached_file($id); if (!avir_rnw_is_local_file($path)) return;
    $key=realpath($path);
    if (isset($GLOBALS['avir_rnw_uploaded_names'][$key])) {
        $name=$GLOBALS['avir_rnw_uploaded_names'][$key]; unset($GLOBALS['avir_rnw_uploaded_names'][$key]);
        update_post_meta($id,'_avir_rnw_original_filename',wp_slash($name));
    }
}
function avir_rnw_metadata_source($id,$fallback) {
    $source=get_post_meta($id,'_avir_rnw_original_filename',true);
    return is_string($source)&&$source!==''?pathinfo($source,PATHINFO_FILENAME):$fallback;
}
function avir_rnw_alt_with_affixes($name,$prefix,$suffix,$exact) {
    if ($exact) return trim((string)$prefix.trim($name).(string)$suffix);
    return implode(' ',array_filter(array(trim((string)$prefix),trim($name),trim((string)$suffix)),function($v){return $v!=='';}));
}

function avir_rnw_feature_summary($saved) {
    $groups=array(
        'watermark_block'=>array(__('Watermarking','avir-image-resize-watermark-optimize'),(bool)get_option('avir_watermark_enable')),
        'resize_block'=>array(__('Resizing & compression','avir-image-resize-watermark-optimize'),(bool)get_option('avir_resize_enable')),
        'data_meta_tags'=>array(__('Image SEO & filenames','avir-image-resize-watermark-optimize'),get_option('avir_alt_from_filename')||get_option('avir_title_from_filename')||get_option('avir_normalize_image_filenames')),
        'data_features_tags'=>array(__('Lightbox & responsive layout','avir-image-resize-watermark-optimize'),avir_rnw_get_option_logic('avir_features_image_lightbox',1)||avir_rnw_get_option_logic('avir_features_dyn_image_sizes',1)||avir_rnw_get_option_logic('avir_features_dis_right_click',1)),
        'data_img_size_tags'=>array(__('Theme tweaks','avir-image-resize-watermark-optimize'),(get_option('avir_tweaks_enable')&&(get_option('avir_tweaks_clear_float_tags')||get_option('avir_tweaks_pad_numbul_lists')||get_option('avir_tweaks_rem_edit_captns')||get_option('avir_tweaks_rem_post_captns')))||get_option('avir_tweaks_content_clearance')),
        'image_processing'=>array(__('Image processing options','avir-image-resize-watermark-optimize'),get_option('avir_resize_enable')||get_option('avir_watermark_enable'))
    );
    $html='<details class="avir-rnw-discovery"'.($saved?' open':'').'><summary>'.esc_html__('Explore your image tools','avir-image-resize-watermark-optimize').'</summary><p>'.esc_html__('These are saved feature switches. Test image-processing and theme-dependent options separately.','avir-image-resize-watermark-optimize').'</p><ul>';
    foreach ($groups as $id=>$group) $html.='<li><a class="avir-rnw-tab-link" href="#tabid_'.esc_attr($id).'">'.esc_html($group[0]).'</a> - '.esc_html($group[1]?__('Enabled','avir-image-resize-watermark-optimize'):__('Not enabled','avir-image-resize-watermark-optimize')).'</li>';
    $html.='</ul><p><a href="'.esc_url(avir_rnw_config_admin_url()).'">'.esc_html__('Back up or transfer your settings and watermark','avir-image-resize-watermark-optimize').'</a></p></details>';
    return $html;
}
// Optional editor conveniences. Stored output uses ordinary HTML and does not require theme CSS.
function avir_rnw_editor_enabled() { return (bool)get_option('avir_rnw_editor_tools'); }
add_action('admin_init','avir_rnw_editor_classic');
function avir_rnw_editor_classic() {
    if (!avir_rnw_editor_enabled() || !current_user_can('edit_posts') && !current_user_can('edit_pages')) return;
    add_filter('mce_external_plugins','avir_rnw_editor_classic_plugin');
    add_filter('mce_buttons','avir_rnw_editor_classic_button');
    add_filter('tiny_mce_before_init','avir_rnw_editor_classic_config');
}
function avir_rnw_editor_classic_plugin($plugins) { $plugins['avir_rnw_tools']=AVIR_RNW_PLUGIN_URL.'js/editor-classic.js?ver='.AVIR_RNW_PLG_VERSION; return $plugins; }
function avir_rnw_editor_classic_button($buttons) { if (!in_array('avir_rnw_tools',$buttons,true)) $buttons[]='avir_rnw_tools'; return $buttons; }
function avir_rnw_editor_classic_config($init) {
    $init['avir_rnw_dynamic_enabled']= (bool)avir_rnw_get_option_logic('avir_features_dyn_image_sizes',1);
    $labels=array(
        'AVIR Image Tools'=>__('AVIR Image Tools','avir-image-resize-watermark-optimize'),
        'How to use'=>__('How to use','avir-image-resize-watermark-optimize'),
        'Responsive image width'=>__('Responsive image width','avir-image-resize-watermark-optimize'),
        'Image alignment'=>__('Image alignment','avir-image-resize-watermark-optimize'),
        'Image spacing (top and bottom)'=>__('Image spacing (top and bottom)','avir-image-resize-watermark-optimize'),
        'Lightbox behavior'=>__('Lightbox behavior','avir-image-resize-watermark-optimize'),
        'Use site default'=>__('Use site default','avir-image-resize-watermark-optimize'),
        'Disable for this image'=>__('Disable for this image','avir-image-resize-watermark-optimize'),
        'Reset AVIR formatting'=>__('Reset AVIR formatting','avir-image-resize-watermark-optimize'),
        'Image properties'=>__('Image properties','avir-image-resize-watermark-optimize'),
        'Clear floating images after selection'=>__('Clear floating images after selection','avir-image-resize-watermark-optimize'),
        'Insert vertical spacer after selection'=>__('Insert vertical spacer after selection','avir-image-resize-watermark-optimize'),
        'AVIR Image Tools - select an image to adjust formatting'=>__('AVIR Image Tools - select an image to adjust formatting','avir-image-resize-watermark-optimize'),
        'Left'=>__('Left','avir-image-resize-watermark-optimize'),
        'Center'=>__('Center','avir-image-resize-watermark-optimize'),
        'Right'=>__('Right','avir-image-resize-watermark-optimize'),
        'None'=>__('None','avir-image-resize-watermark-optimize'),
        'Attachment ID:'=>__('Attachment ID:','avir-image-resize-watermark-optimize'),
        'Not available'=>__('Not available','avir-image-resize-watermark-optimize'),
        'Dimensions:'=>__('Dimensions:','avir-image-resize-watermark-optimize'),
        'ALT text:'=>__('ALT text:','avir-image-resize-watermark-optimize'),
        'Not set'=>__('Not set','avir-image-resize-watermark-optimize'),
        'URL:'=>__('URL:','avir-image-resize-watermark-optimize'),
        'Click an image, then choose a formatting option. Responsive widths require Dynamic size images and a medium, large or full-size Media Library image. Captioned images support compatible widths; use the native image controls for other caption formatting. Clear floats and spacers are inserted after the selected content. Use Undo to reverse a change.'=>__('Click an image, then choose a formatting option. Responsive widths require Dynamic size images and a medium, large or full-size Media Library image. Captioned images support compatible widths; use the native image controls for other caption formatting. Clear floats and spacers are inserted after the selected content. Use Undo to reverse a change.','avir-image-resize-watermark-optimize')
    );
    foreach ($labels as $key=>$label) $init['avir_rnw_tool_label_'.preg_replace('/[^a-zA-Z0-9]/','_',$key)]=$label;
    return $init;
}
// New styles apply only to explicit toolbar classes; no existing layout declarations are changed.
function avir_rnw_editor_spacing_css() {
    $css='';
    foreach (array(10,20,30,40,60) as $px) $css.='img.avir-rnw-space-'.$px.'{margin-top:'.$px.'px!important;margin-bottom:'.$px.'px!important;}';
    return $css;
}
function avir_rnw_editor_spacing_init($init) {
    $init['content_style']=(isset($init['content_style'])?$init['content_style'].' ':'').avir_rnw_editor_spacing_css();
    return $init;
}
add_filter('tiny_mce_before_init','avir_rnw_editor_spacing_init');
function avir_rnw_editor_spacing_frontend() {
    // Keep previously inserted spacing classes effective even if the toolbar is later disabled.
    if (!is_singular()) return;
    wp_register_style('avir-rnw-image-spacing',false,array(),AVIR_RNW_PLG_VERSION);
    wp_enqueue_style('avir-rnw-image-spacing');
    wp_add_inline_style('avir-rnw-image-spacing',avir_rnw_editor_spacing_css());
}
add_action('wp_enqueue_scripts','avir_rnw_editor_spacing_frontend',20);
add_action('init','avir_rnw_editor_block');
function avir_rnw_editor_block() {
    if (!function_exists('register_block_type')) return;
    // Register saved blocks even when the inserter option is off, so published content remains valid.
    wp_register_script('avir-rnw-editor-block',AVIR_RNW_PLUGIN_URL.'js/editor-block.js',array('wp-blocks','wp-element','wp-i18n'),AVIR_RNW_PLG_VERSION,true);
    if (function_exists('wp_set_script_translations')) wp_set_script_translations('avir-rnw-editor-block','avir-image-resize-watermark-optimize');
    wp_add_inline_script('avir-rnw-editor-block','window.avirRnwEditorEnabled='.wp_json_encode(avir_rnw_editor_enabled()).';','before');
    register_block_type('avir-image-tools/clear-float',array('editor_script'=>'avir-rnw-editor-block','supports'=>array('html'=>false,'inserter'=>avir_rnw_editor_enabled())));
}
