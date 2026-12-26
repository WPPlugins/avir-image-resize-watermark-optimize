<?php
if (!defined('ABSPATH')) exit;

// Schema 1 is a data-only portable format. Never restore arbitrary option names or paths.
function avir_rnw_config_rules() {
    return array(
        'avir_resize_enable'=>'bool','avir_resize_max_width'=>array(100,10000),'avir_resize_max_height'=>array(100,10000),
        'avir_watermark_enable'=>'bool','avir_watermark_position'=>array('TL','TR','CN','BL','BR'),'avir_watermark_percentage'=>array(5,100),
        'avir_watermark_margin'=>array(0,10),'avir_watermark_transparency'=>array(5,100),'avir_watermark_upscale'=>'bool',
        'avir_rnw_text_watermark'=>'text-watermark','avir_normalize_image_filenames'=>'bool','avir_rnw_filename_keep_case'=>'bool','avir_alt_from_filename'=>'bool',
        'avir_title_from_filename'=>'bool','avir_metadata_case'=>array('preserve','title','lower'),'avir_alt_exact_affixes'=>'bool','avir_metadata_strip_video_suffix'=>'bool',
        'avir_alt_attr_prefix'=>'affix','avir_alt_attr_suffix'=>'affix','avir_proc_img_quality'=>array(10,100),
        'avir_proc_rsz_ignore_str'=>'ignore','avir_proc_wtm_ignore_str'=>'ignore','avir_remove_ign_str_alt'=>'bool',
        'avir_proc_min_size'=>array(50,9950),'avir_proc_max_size'=>array(60,10000),'avir_proc_sizes_to_proccess'=>'sizes','avir_proc_interlace_enable'=>'bool',
        'avir_features_enable'=>'bool','avir_features_show_media_ids'=>'bool','avir_features_image_lightbox'=>'bool',
        'avir_features_image_lb_classes'=>'classes','avir_features_dyn_image_sizes'=>'bool','avir_features_dis_right_click'=>'bool',
        'avir_tweaks_content_clearance'=>'bool','avir_tweaks_enable'=>'bool','avir_tweaks_clear_float_tags'=>'headings',
        'avir_tweaks_pad_numbul_lists'=>'bool','avir_tweaks_rem_post_captns'=>'bool','avir_tweaks_rem_edit_captns'=>'bool',
        'avir_rnw_editor_tools'=>'bool','avir_rnw_keep_originals'=>'bool'
    );
}
function avir_rnw_config_value($key,$value,$rule) {
    if ($rule==='text-watermark') {
        if (!is_array($value) || array_diff_key($value,avir_rnw_text_defaults())) return null;
        $v=avir_rnw_validate_text_options(array_map(function($x){return is_scalar($x)?(string)$x:null;},$value));
        return $v?:null;
    }
    if ($rule==='bool') return in_array($value,array(0,1,'0','1','',false,true),true)?(int)$value:null;
    if (is_array($rule)) {
        if (is_int($rule[0])) return (is_int($value)||(is_string($value)&&preg_match('/\A[0-9]{1,5}\z/D',$value))) && (int)$value >= $rule[0] && (int)$value <= $rule[1] ? (int)$value : null;
        return is_string($value)&&in_array($value,$rule,true)?$value:null;
    }
    if (!is_string($value) || !preg_match('//u',$value) || preg_match('/[\x00-\x1f\x7f<>]/',$value)) return null;
    $len=preg_match_all('/./us',$value,$unused);
    if ($rule==='affix') return $len<=25 && preg_match('/\A[\p{L}\p{N}\p{M} ._+()!?&=*%,:\/\-]*\z/uD',$value)?$value:null;
    if ($rule==='ignore') return $len<=80 && preg_match('/\A[\p{L}\p{N}\p{M} ()_\-,.*]*\z/uD',$value)?$value:null;
    if ($rule==='sizes') return $len>=3 && $len<=200 && preg_match('/\A[\p{L}\p{N} _\-,]+\z/uD',$value)?$value:null;
    if ($rule==='classes') return $len<=80 && preg_match('/\A[\p{L}\p{N} _\-,{}]*\z/uD',$value)?$value:null;
    if ($rule==='headings') {
        if ($len>25) return null;
        foreach (explode(',',$value) as $tag) if (!in_array(trim($tag),array('','h1','h2','h3','h4'),true)) return null;
        return $value;
    }
    return null;
}
function avir_rnw_config_graphic($bytes) {
    if (!is_string($bytes)||strlen($bytes)>2*1024*1024||strlen($bytes)<8) return false;
    $i=@getimagesizefromstring($bytes);
    if (!$i||!in_array($i[2],array(IMAGETYPE_PNG,IMAGETYPE_JPEG),true)||$i[0]<1||$i[1]<1||$i[0]*$i[1]>16000000) return false;
    return $i[2]===IMAGETYPE_PNG?'png':'jpg';
}
function avir_rnw_config_manifest($include_graphic=true) {
    $settings=array();
    foreach (avir_rnw_config_rules() as $key=>$rule) {
        $value=get_option($key,null);
        if ($value===null) continue;
        $checked=avir_rnw_config_value($key,$value,$rule);
        if ($checked===null) return new WP_Error('invalid_setting',sprintf(
            /* translators: %s: Name of the invalid setting. */
            __('Cannot export an invalid saved setting: %s. Open its settings tab and correct it first.','avir-image-resize-watermark-optimize'),$key));
        $settings[$key]=$checked;
    }
    $graphic=null; $file=get_option('avir_watermark_file');
    if ($include_graphic && !empty($file['file'])) {
        if (!avir_rnw_is_local_image($file['file'],true)||filesize($file['file'])>2*1024*1024) return new WP_Error('graphic',__('The saved graphic is missing or exceeds the 2 MB transfer limit. Save a smaller valid graphic before exporting.','avir-image-resize-watermark-optimize'));
        $bytes=file_get_contents($file['file']); $ext=avir_rnw_config_graphic($bytes);
        if (!$ext) return new WP_Error('graphic',__('The saved graphic is not a supported JPEG or PNG.','avir-image-resize-watermark-optimize'));
        $graphic=array('format'=>$ext,'sha256'=>hash('sha256',$bytes),'data'=>base64_encode($bytes));
    }
    return array('product'=>'avir-image-resize-watermark-optimize','schema'=>1,'plugin_version'=>AVIR_RNW_PLG_VERSION,'settings'=>$settings,'graphic'=>$graphic);
}
function avir_rnw_config_validate($data,$safe_layout=true) {
    if (!is_array($data)) return new WP_Error('format',__('Invalid configuration file.','avir-image-resize-watermark-optimize'));
    $legacy=!isset($data['schema']);
    if ($legacy) {
        // Old flat JSON snapshots contained absolute paths. Only known settings are portable.
        if (!array_intersect_key($data,avir_rnw_config_rules())) return new WP_Error('format',__('This is not a recognized AVIR settings backup.','avir-image-resize-watermark-optimize'));
        $data=array('product'=>'avir-image-resize-watermark-optimize','schema'=>1,'plugin_version'=>'legacy','settings'=>$data,'graphic'=>null);
    }
    if (!isset($data['product'],$data['schema'],$data['plugin_version'],$data['settings']) || !in_array($data['product'],array('avir-image-resize-watermark-optimize','image-resize-watermark-optimize'),true) || $data['schema']!==1 || !is_string($data['plugin_version']) || !is_array($data['settings'])) return new WP_Error('schema',__('Unsupported backup schema. Update the plugin before importing a backup from a newer format.','avir-image-resize-watermark-optimize'));
    // A later plugin can change semantics without changing a field's type. Fail closed.
    if (!$legacy && (!preg_match('/\A[0-9]+(?:\.[0-9]+){1,2}\z/D',$data['plugin_version']) || version_compare($data['plugin_version'],AVIR_RNW_PLG_VERSION,'>'))) return new WP_Error('version',__('This backup is from a newer plugin version. Update before importing it.','avir-image-resize-watermark-optimize'));
    $rules=avir_rnw_config_rules(); $values=array(); $ignored=0;
    foreach ($data['settings'] as $key=>$value) {
        if (!isset($rules[$key]) || ($legacy && ($value===false || $value===null))) { $ignored++; continue; }
        $valid=avir_rnw_config_value($key,$value,$rules[$key]);
        if ($valid===null) return new WP_Error('value',sprintf(
            /* translators: %s: Name of the invalid setting in the backup. */
            __('Invalid backup value: %s. No settings were changed.','avir-image-resize-watermark-optimize'),$key));
        $values[$key]=$valid;
    }
    if (!$values) return new WP_Error('empty',__('The backup contains no supported settings.','avir-image-resize-watermark-optimize'));
    // Migration for the previous combined title/ALT setting. Missing later settings remain unchanged.
    if (!isset($values['avir_title_from_filename']) && isset($values['avir_alt_from_filename'])) $values['avir_title_from_filename']=$values['avir_alt_from_filename'];
    if (!isset($values['avir_metadata_case']) && isset($values['avir_alt_from_filename'])) $values['avir_metadata_case']='title';
    if (!isset($values['avir_alt_exact_affixes']) && isset($values['avir_alt_from_filename'])) $values['avir_alt_exact_affixes']=1;
    $graphic=null;
    if (isset($data['graphic'])) {
        $g=$data['graphic'];
        if (!is_array($g)||!isset($g['format'],$g['sha256'],$g['data'])||!is_string($g['data'])||strlen($g['data'])>2800000||!is_string($g['sha256'])) return new WP_Error('graphic',__('Invalid embedded graphic.','avir-image-resize-watermark-optimize'));
        $bytes=base64_decode($g['data'],true); $ext=avir_rnw_config_graphic($bytes);
        if (!$ext||$ext!==$g['format']||!hash_equals(hash('sha256',$bytes),$g['sha256'])) return new WP_Error('graphic',__('The embedded graphic failed its integrity check.','avir-image-resize-watermark-optimize'));
        $graphic=array('data'=>$g['data'],'format'=>$ext,'sha256'=>$g['sha256']);
    }
    if ($safe_layout) foreach (array('avir_features_dyn_image_sizes','avir_features_image_lightbox','avir_features_dis_right_click','avir_tweaks_enable','avir_tweaks_content_clearance','avir_rnw_editor_tools') as $key) if (isset($values[$key])) $values[$key]=0;
    $min=isset($values['avir_proc_min_size'])?$values['avir_proc_min_size']:(int)get_option('avir_proc_min_size',50);
    $max=isset($values['avir_proc_max_size'])?$values['avir_proc_max_size']:(int)get_option('avir_proc_max_size',10000);
    if ($min>=$max) return new WP_Error('range',__('The minimum image dimension must be smaller than the maximum.','avir-image-resize-watermark-optimize'));
    // Do not activate an imported image watermark without its actual source graphic.
    $mode=isset($values['avir_rnw_text_watermark'])?$values['avir_rnw_text_watermark']:avir_rnw_text_options();
    if (!empty($values['avir_watermark_enable']) && ($mode['mode']==='image' && !$graphic || $mode['mode']==='text' && (empty($mode['text'])||!avir_rnw_text_font_usable($mode)))) $values['avir_watermark_enable']=0;
    return array('settings'=>$values,'graphic'=>$graphic,'ignored'=>$ignored,'source'=>$data['plugin_version'],'safe_layout'=>$safe_layout);
}
function avir_rnw_config_upload_path() {
    // PHP supplies the temporary path. Validate its origin and size, never alter it as text.
    check_admin_referer('avir_rnw_config_action');
    // phpcs:disable WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- The temporary file path is accepted only after is_uploaded_file(); other client metadata is not used.
    $path=isset($_FILES['avir_config_file']['tmp_name']) && is_string($_FILES['avir_config_file']['tmp_name']) ? $_FILES['avir_config_file']['tmp_name'] : '';
    // phpcs:enable WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
    $error=isset($_FILES['avir_config_file']['error']) && is_int($_FILES['avir_config_file']['error']) ? (int)$_FILES['avir_config_file']['error'] : UPLOAD_ERR_NO_FILE;
    return $error===UPLOAD_ERR_OK && $path!=='' && is_uploaded_file($path) ? $path : '';
}
function avir_rnw_config_parse_upload($path) {
    if (!is_string($path)||$path===''||!is_uploaded_file($path)) return new WP_Error('upload',__('Choose a configuration file no larger than 3 MB.','avir-image-resize-watermark-optimize'));
    if (filesize($path)>3*1024*1024) return new WP_Error('upload',__('Choose a configuration file no larger than 3 MB.','avir-image-resize-watermark-optimize'));
    $head=file_get_contents($path,false,null,0,4);
    if ($head==="PK\x03\x04") {
        if (!class_exists('ZipArchive')) return new WP_Error('zip',__('PHP ZIP support is required to open this archive. Use a JSON backup or enable ZIP on your server.','avir-image-resize-watermark-optimize'));
        $zip=new ZipArchive(); if ($zip->open($path)!==true) return new WP_Error('zip',__('Cannot read ZIP archive.','avir-image-resize-watermark-optimize'));
        $stat=$zip->statIndex(0); $json=false;
        if ($zip->numFiles===1 && $stat && $stat['name']==='config.json' && $stat['size']<=3*1024*1024) $json=$zip->getFromIndex(0,3*1024*1024+1);
        $zip->close();
    } else $json=file_get_contents($path,false,null,0,3*1024*1024+1);
    if (!is_string($json)||strlen($json)>3*1024*1024) return new WP_Error('archive',__('Unsupported archive contents.','avir-image-resize-watermark-optimize'));
    $data=json_decode($json,true,16);
    return json_last_error()===JSON_ERROR_NONE?$data:new WP_Error('json',__('The backup is not valid JSON.','avir-image-resize-watermark-optimize'));
}
function avir_rnw_config_admin_url() { return admin_url('admin.php?page='.AVIR_RNW_ADMIN_PGT_SETTINGS.'-transfer'); }
function avir_rnw_config_store_graphic($graphic) {
    $bytes=base64_decode($graphic['data'],true); $ext=avir_rnw_config_graphic($bytes);
    if (!$ext || $ext!==$graphic['format'] || !hash_equals(hash('sha256',$bytes),$graphic['sha256'])) return false;
    // Decode and re-encode rather than serving untrusted archive bytes verbatim.
    if (!function_exists('imagecreatefromstring')||!function_exists('imagepng')||!function_exists('imagejpeg')) return false;
    $dir=avir_rnw_watermark_upload_dir(array()); if (!empty($dir['error'])||empty($dir['path'])) return false;
    $im=@imagecreatefromstring($bytes); if (!avir_rnw_is_image_resource($im)) return false;
    $name='import-'.wp_generate_password(24,false,false).'.'.$ext; $path=trailingslashit($dir['path']).$name;
    if (file_exists($path)||is_link($path)) { imagedestroy($im); return false; }
    if ($ext==='png') { imagealphablending($im,false); imagesavealpha($im,true); $ok=imagepng($im,$path); }
    else $ok=imagejpeg($im,$path,100);
    imagedestroy($im);
    if (!$ok || !avir_rnw_is_local_image($path,true)) { if (is_file($path)&&!is_link($path)) wp_delete_file($path); return false; }
    return array('file'=>$path,'url'=>trailingslashit($dir['url']).$name,'type'=>$ext==='png'?'image/png':'image/jpeg');
}
// MySQL/MariaDB release named locks when the owning connection closes, including
// after a fatal PHP error. No persistent option or time-based forced unlock.
function avir_rnw_config_lock_state($token=null) {
    static $active=null;
    if ($token!==null) $active=$token===false?null:$token;
    return $active;
}
function avir_rnw_config_lock() {
    global $wpdb;
    if (avir_rnw_config_lock_state()!==null) return new WP_Error('busy',avir_rnw_config_busy_message());
    // Scope to the actual database and site options table (including multisite).
    $name='avir_rnw_'.substr(hash('sha256',DB_NAME.'|'.$wpdb->options),0,48);
    $previous=$wpdb->suppress_errors(true);
    try {
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Connection-owned mutex; caching would be incorrect and unsafe.
        $result=$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)',$name));
    } finally { $wpdb->suppress_errors($previous); }
    if ((string)$result==='0') return new WP_Error('busy',avir_rnw_config_busy_message());
    if ((string)$result!=='1') {
        avir_rnw_error('config-lock-unavailable');
        return new WP_Error('save_unavailable',__('Saving settings is unavailable right now. Your changes were not saved. Check again in a moment. If this continues, contact your hosting provider.','avir-image-resize-watermark-optimize'));
    }
    $token=array('name'=>$name,'id'=>wp_generate_password(24,false,false));
    avir_rnw_config_lock_state($token);
    register_shutdown_function('avir_rnw_config_unlock',$token);
    return $token;
}
function avir_rnw_config_busy_message() {
    return __('Another settings update is still running. Check again in a moment. If this keeps happening, contact plugin support.','avir-image-resize-watermark-optimize');
}
function avir_rnw_config_unlock($token) {
    global $wpdb;
    if (!is_array($token)||avir_rnw_config_lock_state()!==$token) return;
    avir_rnw_config_lock_state(false);
    $previous=$wpdb->suppress_errors(true);
    try {
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Release the mutex on the owning connection, never through a cache.
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$token['name']));
    } finally { $wpdb->suppress_errors($previous); }
}
// A check is a new GET request, never a repeat of a save, import or batch.
function avir_rnw_config_retry_html($url) {
    return '<p><a class="button button-secondary" href="'.esc_url(add_query_arg('avir_check_save','1',$url)).'">'.esc_html__('Check again','avir-image-resize-watermark-optimize').'</a></p>';
}
function avir_rnw_config_apply($plan) {
    $lock=avir_rnw_config_lock();
    if (is_wp_error($lock)) return $lock;
    try {
        if (isset($plan['expected_fingerprint'])&&!hash_equals($plan['expected_fingerprint'],avir_rnw_config_fingerprint($plan))) return new WP_Error('changed',__('Settings changed after the preview. Validate the backup again.','avir-image-resize-watermark-optimize'));
        return avir_rnw_config_apply_locked($plan);
    } finally { avir_rnw_config_unlock($lock); }
}
function avir_rnw_config_fingerprint($plan) {
    $current=array(); foreach (array_keys($plan['settings']+array('avir_watermark_file'=>null)) as $key) $current[$key]=get_option($key,null);
    return hash('sha256',serialize($current));
}
function avir_rnw_config_apply_locked($plan) {
    // Preserve current options and the graphic reference before changing anything.
    $values=$plan['settings']; $before=array();
    foreach (array_keys($values+array('avir_watermark_file'=>null)) as $key) $before[$key]=get_option($key,null);
    $snapshot=array('schema'=>1,'version'=>AVIR_RNW_PLG_VERSION,'time'=>time(),'values'=>$before);
    if (!update_option('avir_rnw_import_rollback',$snapshot,false) && get_option('avir_rnw_import_rollback')!==$snapshot) return new WP_Error('backup',__('Could not create a rollback snapshot. Import cancelled.','avir-image-resize-watermark-optimize'));
    $new_file=null;
    if ($plan['graphic']) {
        $new_file=avir_rnw_config_store_graphic($plan['graphic']);
        if (!$new_file) return new WP_Error('graphic',__('Could not prepare the imported graphic. Existing settings are unchanged. Check GD and upload directory permissions.','avir-image-resize-watermark-optimize'));
        $values['avir_watermark_file']=$new_file;
    }
    foreach ($values as $key=>$value) {
        if (!update_option($key,$value) && get_option($key,null)!=$value) {
            $restored=avir_rnw_config_restore_values($before);
            if ($new_file && $restored) wp_delete_file($new_file['file']);
            return new WP_Error('write',$restored?__('A settings write failed. Previous values were restored.','avir-image-resize-watermark-optimize'):__('A settings write and rollback failed. Restore your site backup before further changes.','avir-image-resize-watermark-optimize'));
        }
    }
    return true;
}
function avir_rnw_config_restore_values($values) {
    $ok=true;
    foreach ($values as $key=>$value) {
        if ($key!=='avir_watermark_file' && !isset(avir_rnw_config_rules()[$key])) { $ok=false; continue; }
        if ($value===null) { delete_option($key); if (get_option($key,null)!==null) $ok=false; }
        elseif (!update_option($key,$value) && get_option($key,null)!=$value) $ok=false;
    }
    return $ok;
}
add_action('admin_post_avir_rnw_config_export','avir_rnw_config_export');
function avir_rnw_config_export() {
    if (!current_user_can('manage_options')) wp_die('Forbidden', '', array('response'=>403));
    check_admin_referer('avir_rnw_config_export');
    $lock=avir_rnw_config_lock();
    if (is_wp_error($lock)) wp_die(esc_html($lock->get_error_message()).wp_kses_post(avir_rnw_config_retry_html(avir_rnw_config_admin_url())), '', array('response'=>$lock->get_error_code()==='busy'?409:503));
    try { $manifest=avir_rnw_config_manifest(isset($_POST['avir_include_graphic']) && $_POST['avir_include_graphic']==='1'); }
    finally { avir_rnw_config_unlock($lock); }
    if (is_wp_error($manifest)) wp_die(esc_html($manifest->get_error_message()));
    $json=wp_json_encode($manifest,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT);
    if (!is_string($json)) wp_die(esc_html__('Could not encode settings.','avir-image-resize-watermark-optimize'));
    $file=false;
    if (class_exists('ZipArchive')) {
        $file=avir_rnw_processing_temp();
        if ($file) {
            $zip=new ZipArchive();
            if ($zip->open($file,ZipArchive::CREATE|ZipArchive::OVERWRITE)===true) {
                $added=$zip->addFromString('config.json',$json); $closed=$zip->close();
                if (!$added||!$closed) { wp_delete_file($file); $file=false; }
            } else { wp_delete_file($file); $file=false; }
        }
    }
    nocache_headers(); header('X-Content-Type-Options: nosniff');
    header('Content-Type: '.($file?'application/zip':'application/json'));
    header('Content-Disposition: attachment; filename="avir-image-tools-config-'.gmdate('Y-m-d').($file?'.zip':'.json').'"');
    if ($file) {
        // The ZIP was created by this request in the server's temporary directory. It must be streamed without HTML escaping.
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile -- Binary attachment response, not a filesystem modification.
        readfile($file);
        wp_delete_file($file);
    } else {
        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_json_encode() output is served as an attachment with application/json and nosniff headers.
        echo $json;
    }
    exit;
}
function avir_rnw_config_page() {
    if (!current_user_can('manage_options')) return;
    $plan=null; $message=''; $error=false; $retry=false; $key='avir_rnw_import_'.get_current_user_id();
    if (isset($_POST['avir_config_action']) && is_string($_POST['avir_config_action'])) {
        check_admin_referer('avir_rnw_config_action');
        $action=sanitize_key(wp_unslash($_POST['avir_config_action']));
        if ($action==='preview') {
            delete_transient($key);
            $data=avir_rnw_config_parse_upload(avir_rnw_config_upload_path());
            $safe=!isset($_POST['avir_allow_layout']);
            $plan=is_wp_error($data)?$data:avir_rnw_config_validate($data,$safe);
            if (!is_wp_error($plan)) {
                $plan['token']=wp_generate_password(32,false,false);
                // Store only the canonical allowlisted settings and validated image data, not the uploaded document.
                $canonical=array('product'=>'avir-image-resize-watermark-optimize','schema'=>1,'plugin_version'=>AVIR_RNW_PLG_VERSION,'settings'=>$plan['settings'],'graphic'=>$plan['graphic']);
                if (!set_transient($key,array('validated'=>$canonical,'safe'=>$safe,'token'=>$plan['token'],'fingerprint'=>avir_rnw_config_fingerprint($plan)),15*MINUTE_IN_SECONDS)) $plan=new WP_Error('stage',__('Could not stage the import. No settings were changed.','avir-image-resize-watermark-optimize'));
            }
        } elseif ($action==='apply') {
            $staged=get_transient($key); $token=isset($_POST['avir_import_token'])&&is_string($_POST['avir_import_token'])?sanitize_text_field(wp_unslash($_POST['avir_import_token'])):'';
            if (!is_array($staged)||!isset($staged['validated'],$staged['token'],$staged['safe'])||!is_string($staged['token'])||!hash_equals($staged['token'],$token)) $plan=new WP_Error('expired',__('The import preview expired. Upload the backup again.','avir-image-resize-watermark-optimize'));
            else {
                delete_transient($key);
                $plan=avir_rnw_config_validate($staged['validated'],(bool)$staged['safe']);
                if (!is_wp_error($plan)) {
                    if (empty($staged['fingerprint'])||!hash_equals($staged['fingerprint'],avir_rnw_config_fingerprint($plan))) $plan=new WP_Error('changed',__('Settings changed after the preview. Validate the backup again before importing.','avir-image-resize-watermark-optimize'));
                    else { $plan['expected_fingerprint']=$staged['fingerprint']; $plan=avir_rnw_config_apply($plan); }
                }
                if ($plan===true) { $message=__('Configuration imported. Test a spare image and review your theme before activating additional features.','avir-image-resize-watermark-optimize'); $plan=null; }
            }
        } elseif ($action==='rollback') {
            $lock=avir_rnw_config_lock();
            if (is_wp_error($lock)) $plan=$lock;
            else { try {
                $snapshot=get_option('avir_rnw_import_rollback');
                if (empty($snapshot['values'])||!isset($snapshot['schema'],$snapshot['version'])||$snapshot['schema']!==1||$snapshot['version']!==AVIR_RNW_PLG_VERSION) $plan=new WP_Error('rollback',__('There is no saved import to undo in this plugin version.','avir-image-resize-watermark-optimize'));
                elseif (!empty($snapshot['values']['avir_watermark_file']['file']) && !avir_rnw_is_local_image($snapshot['values']['avir_watermark_file']['file'],true)) $plan=new WP_Error('rollback',__('The previous watermark file is missing. Restore it from your site backup before trying again.','avir-image-resize-watermark-optimize'));
                elseif (avir_rnw_config_restore_values($snapshot['values'])) { delete_option('avir_rnw_import_rollback'); $message=__('Previous settings restored. Your images were not changed.','avir-image-resize-watermark-optimize'); }
                else $plan=new WP_Error('rollback',__('Some settings could not be restored. Use your site backup before making further changes.','avir-image-resize-watermark-optimize'));
            } finally { avir_rnw_config_unlock($lock); } }
        }
        if (is_wp_error($plan)) { $retry=in_array($plan->get_error_code(),array('busy','save_unavailable'),true); $message=$plan->get_error_message(); if ($retry) $message.=' '.__('This attempt did not change your saved settings.','avir-image-resize-watermark-optimize'); $error=true; $plan=null; }
    }
    if (!$_POST && isset($_GET['avir_check_save']) && $_GET['avir_check_save']==='1') {
        $check=avir_rnw_config_lock();
        if (is_wp_error($check)) { $message=$check->get_error_message(); $error=true; $retry=true; }
        else { avir_rnw_config_unlock($check); $message=__('You can change your settings again. To import a backup, select the file and preview it again.','avir-image-resize-watermark-optimize'); }
    }
    echo '<div class="wrap"><h1>'.esc_html__('Configuration Backup & Transfer','avir-image-resize-watermark-optimize').'</h1><p><a href="'.esc_url(AVIR_RNW_PLUGIN_SETTINGS_URL).'">'.esc_html__('Return to settings','avir-image-resize-watermark-optimize').'</a></p>';
    if ($message) echo '<div class="notice notice-'.($retry?'warning':($error?'error':'success')).' inline"><p>'.esc_html($message).'</p>'.($retry?wp_kses_post(avir_rnw_config_retry_html(avir_rnw_config_admin_url())):'').'</div>';
    echo '<h2>'.esc_html__('Export configuration','avir-image-resize-watermark-optimize').'</h2><p>'.esc_html__('Download a single backup containing your settings, text watermark and, if selected, your saved logo (up to 2 MB). The logo is embedded inside the backup, not downloaded as a separate image. ZIP is used when supported; otherwise JSON. Both formats restore the logo automatically. Media Library images are not included. Keep the backup private.','avir-image-resize-watermark-optimize').'</p><form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="avir_rnw_config_export">'; wp_nonce_field('avir_rnw_config_export'); echo '<p><label><input type="checkbox" name="avir_include_graphic" value="1" checked> '.esc_html__('Include the saved watermark graphic','avir-image-resize-watermark-optimize').'</label></p>'; submit_button(__('Export configuration','avir-image-resize-watermark-optimize'),'primary'); echo '</form><hr><h2>'.esc_html__('Import configuration','avir-image-resize-watermark-optimize').'</h2><p>'.esc_html__('Back up your database and uploads before importing. Review the proposed changes first. Unknown settings are skipped and missing settings are preserved. Newer schemas or versions are rejected. Legacy JSON backups cannot restore graphics from an old file path.','avir-image-resize-watermark-optimize').'</p><form method="post" enctype="multipart/form-data" action="'.esc_url(avir_rnw_config_admin_url()).'">'; wp_nonce_field('avir_rnw_config_action'); echo '<input type="hidden" name="avir_config_action" value="preview"><p><label for="avir_config_file">'.esc_html__('Configuration file','avir-image-resize-watermark-optimize').'</label> <input type="file" id="avir_config_file" name="avir_config_file" accept=".zip,.json" required></p><p><label><input type="checkbox" name="avir_allow_layout" value="1"> '.esc_html__('Allow imported layout, lightbox and editor features to remain enabled (test your theme first).','avir-image-resize-watermark-optimize').'</label></p>'; submit_button(__('Validate & Preview Import','avir-image-resize-watermark-optimize'),'secondary'); echo '</form>';
    if (is_array($plan)) {
        echo '<h2>'.esc_html__('Review proposed changes','avir-image-resize-watermark-optimize').'</h2><p>'.esc_html(sprintf(
            /* translators: 1: Source plugin version. 2: Number of supported settings. 3: Number of ignored entries. */
            __('Source version: %1$s. Supported settings: %2$d. Ignored entries: %3$d.','avir-image-resize-watermark-optimize'),$plan['source'],count($plan['settings']),$plan['ignored'])).'</p><p>'.esc_html($plan['graphic']?__('Graphic included. It will be stored locally without deleting the previous graphic.','avir-image-resize-watermark-optimize'):__('No portable graphic included. Existing graphic is retained; imported automatic graphic watermarking is switched off.','avir-image-resize-watermark-optimize')).'</p><p>'.esc_html($plan['safe_layout']?__('Imported theme-sensitive switches are turned off; their values can be re-enabled later.','avir-image-resize-watermark-optimize'):__('Imported layout switches will be applied.','avir-image-resize-watermark-optimize')).'</p><table class="widefat striped"><thead><tr><th>'.esc_html__('Setting','avir-image-resize-watermark-optimize').'</th><th>'.esc_html__('Current','avir-image-resize-watermark-optimize').'</th><th>'.esc_html__('Imported','avir-image-resize-watermark-optimize').'</th></tr></thead><tbody>';
        foreach ($plan['settings'] as $name=>$value) { $old=get_option($name,null); if ($old==$value) continue; echo '<tr><td>'.esc_html(str_replace('_',' ',substr($name,5))).'</td><td>'.esc_html(is_scalar($old)?(string)$old:wp_json_encode($old)).'</td><td>'.esc_html(is_scalar($value)?(string)$value:wp_json_encode($value)).'</td></tr>'; }
        echo '</tbody></table><form method="post" action="'.esc_url(avir_rnw_config_admin_url()).'">'; wp_nonce_field('avir_rnw_config_action'); echo '<input type="hidden" name="avir_config_action" value="apply"><input type="hidden" name="avir_import_token" value="'.esc_attr($plan['token']).'">'; submit_button(__('Confirm & Import Configuration','avir-image-resize-watermark-optimize')); echo '</form>';
    }
    if (get_option('avir_rnw_import_rollback')) { echo '<hr><h2>'.esc_html__('Restore previous configuration','avir-image-resize-watermark-optimize').'</h2><p>'.esc_html__('Undo the last import. This replaces affected settings, not image pixels.','avir-image-resize-watermark-optimize').'</p><form method="post" action="'.esc_url(avir_rnw_config_admin_url()).'">'; wp_nonce_field('avir_rnw_config_action'); echo '<input type="hidden" name="avir_config_action" value="rollback">'; submit_button(__('Restore pre-import settings','avir-image-resize-watermark-optimize'),'secondary'); echo '</form>'; }
    echo '</div>';
}
