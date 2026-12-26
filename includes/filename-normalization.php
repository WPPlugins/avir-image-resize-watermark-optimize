<?php
if (!defined('ABSPATH')) exit;

function avir_rnw_normalize_name($name) {
    // Preserve the extension, tidy the basename and leave collision handling to WordPress.
    $name=preg_replace('/[\x{200B}\x{2060}\x{FEFF}\x{00AD}]/u','',$name);
    if (!is_string($name) || $name==='') return '';
    $ext=pathinfo($name,PATHINFO_EXTENSION);
    $stem=pathinfo($name,PATHINFO_FILENAME);
    $stem=preg_replace('/[\s\p{Z}_\x{2010}-\x{2015}\x{2212}]+/u','-',$stem);
    $stem=preg_replace('/[\x{2018}\x{2019}\x{201C}\x{201D}]/u','',$stem);
    $stem=trim(preg_replace('/-+/','-',$stem),'- .');
    if ($stem==='') $stem='image';
    $name=$stem.($ext!==''?'.'.$ext:'');
    if (get_option('avir_rnw_filename_keep_case',0)) return $stem.($ext!==''?'.'.strtolower($ext):'');
    return function_exists('mb_strtolower') ? mb_strtolower($name,'UTF-8') : strtolower($name);
}
function avir_rnw_normalize_upload($file) {
    if (!is_array($file) || !empty($file['error']) || empty($file['name']) || empty($file['tmp_name']) || !is_string($file['name']) || !is_string($file['tmp_name'])) return $file;
    // Use actual image bytes and WordPress's allowed MIME/extension check, not a client MIME claim.
    if (!is_file($file['tmp_name']) || !is_readable($file['tmp_name'])) return $file;
    $mime=wp_get_image_mime($file['tmp_name']);
    if (!$mime || strpos($mime,'image/')!==0) return $file;
    $type=wp_check_filetype_and_ext($file['tmp_name'],$file['name']);
    if (empty($type['type']) || strpos($type['type'],'image/')!==0 || empty($type['ext'])) return $file;
    $normalized=avir_rnw_normalize_name($file['name']);
    if ($normalized!=='') $file['name']=$normalized;
    return $file;
}
