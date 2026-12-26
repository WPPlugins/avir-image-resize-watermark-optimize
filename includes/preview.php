<?php
if (!defined('ABSPATH')) exit;
add_action('admin_post_avir_rnw_v143_preview','avir_rnw_v143_preview');

function avir_rnw_preview_error($message) {
    nocache_headers();
    status_header(400);
    header('Content-Type: text/plain; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    echo esc_html($message);
    exit;
}
function avir_rnw_preview_field($key) {
    // Called only after check_admin_referer() in avir_rnw_v143_preview(). Values are validated by the numerical, mode, or text-option validators.
    // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Field-specific validation preserves valid watermark characters.
    return isset($_POST[$key]) && is_string($_POST[$key]) ? wp_unslash($_POST[$key]) : '';
}
function avir_rnw_preview_number($key,$min,$max) {
    $value=avir_rnw_preview_field($key);
    return preg_match('/\A[0-9]{1,3}\z/D',$value) && (int)$value >= $min && (int)$value <= $max ? (int)$value : null;
}
function avir_rnw_v143_preview() {
    if (!current_user_can('manage_options')) wp_die(esc_html__('You do not have permission to preview this watermark.','avir-image-resize-watermark-optimize'),'',array('response'=>403));
    if (avir_rnw_request_method()!=='POST') wp_die(esc_html__('Open the watermark settings to preview.','avir-image-resize-watermark-optimize'),'',array('response'=>405));
    check_admin_referer('avir_rnw_v143_preview');
    if (!function_exists('imagecreatetruecolor') || !function_exists('imagepng') || !function_exists('imagecreatefrompng') || !function_exists('imagecreatefromjpeg')) avir_rnw_preview_error(__('Enable PHP GD with JPEG and PNG support to preview a watermark.','avir-image-resize-watermark-optimize'));
    $position=avir_rnw_preview_field('watermark_position');
    $margin=avir_rnw_preview_number('watermark_margin',0,10);
    $opacity=avir_rnw_preview_number('watermark_transparency',5,100);
    $mode=avir_rnw_preview_field('avir_rnw_wm_mode');
    if (!in_array($position,array('TL','TR','CN','BL','BR'),true) || $margin===null || $opacity===null || !in_array($mode,array('text','image'),true)) avir_rnw_preview_error(__('Check the watermark type, position, margin and opacity.','avir-image-resize-watermark-optimize'));
    $image=imagecreatetruecolor(640,400);
    if (!$image) avir_rnw_preview_error(__('Could not create a sample image.','avir-image-resize-watermark-optimize'));
    imagefilledrectangle($image,0,0,639,399,imagecolorallocate($image,210,222,230));
    imagefilledrectangle($image,0,200,639,399,imagecolorallocate($image,53,75,91));
    if ($mode==='text') {
        $input=array();
        foreach (array_keys(avir_rnw_text_defaults()) as $key) $input[$key]=avir_rnw_preview_field('avir_rnw_wm_'.$key);
        $s=avir_rnw_validate_text_options($input);
        if (!$s || !avir_rnw_text_overlay($image,$s,$position,$margin,$opacity)) { imagedestroy($image); avir_rnw_preview_error(__('The text watermark could not be rendered. Check the text, font, style and size.','avir-image-resize-watermark-optimize')); }
    } else {
        $percentage=avir_rnw_preview_number('watermark_percentage',5,100);
        $upscale=avir_rnw_preview_number('watermark_upscale',0,1);
        if ($percentage===null || $upscale===null) avir_rnw_preview_error(__('Check the graphic watermark size.','avir-image-resize-watermark-optimize'));
        // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Structured file metadata is checked below, including is_uploaded_file() and real image type and size.
        $upload=isset($_FILES['wm_img'])?$_FILES['wm_img']:null;
        if ($upload!==null) {
            if (!current_user_can('upload_files') || !is_array($upload) || !isset($upload['error'],$upload['tmp_name']) || $upload['error']!==UPLOAD_ERR_OK || !is_string($upload['tmp_name']) || !is_uploaded_file($upload['tmp_name'])) avir_rnw_preview_error(__('The selected graphic could not be uploaded for preview.','avir-image-resize-watermark-optimize'));
            $path=$upload['tmp_name'];
        } else {
            if (avir_rnw_preview_field('wtm_image_oper')==='delete') avir_rnw_preview_error(__('Select a graphic to preview.','avir-image-resize-watermark-optimize'));
            $file=get_option('avir_watermark_file');
            if (empty($file['file']) || !avir_rnw_is_local_image($file['file'],true)) avir_rnw_preview_error(__('Select or save a valid graphic watermark first.','avir-image-resize-watermark-optimize'));
            $path=$file['file'];
        }
        // Decode only an authenticated temporary upload or the existing local watermark.
        // Bound decoded memory independently of the server's upload-size setting.
        $info=@getimagesize($path);
        if (!$info || !in_array($info[2],array(IMAGETYPE_JPEG,IMAGETYPE_PNG),true) || $info[0]<1 || $info[1]<1 || $info[0]>AVIR_RNW_MAX_IMG_X_SIZE || $info[1]>AVIR_RNW_MAX_IMG_Y_SIZE || $info[0]*$info[1]>12000000 || filesize($path)>20*1024*1024) avir_rnw_preview_error(__('Use a JPEG or PNG graphic up to 12 megapixels and 20 MB for preview.','avir-image-resize-watermark-optimize'));
        // Use the same sizing and merge code as processing, without writing a cache file.
        $applied=false;
        $image=avir_rnw_watermark_img_bin($image,array('wm_preview_source'=>$path,'wm_position'=>$position,'wm_size_prc'=>$percentage,'wm_transpar'=>$opacity,'wm_edge_marg'=>$margin,'wm_size_upsc'=>$upscale),$applied);
        if (!$applied || !avir_rnw_is_image_resource($image)) avir_rnw_preview_error(__('The graphic watermark could not be rendered.','avir-image-resize-watermark-optimize'));
    }
    nocache_headers();
    header('Content-Type: image/png');
    header('X-Content-Type-Options: nosniff');
    imagepng($image); imagedestroy($image); exit;
}
