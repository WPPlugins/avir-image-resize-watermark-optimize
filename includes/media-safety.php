<?php
if (!defined('ABSPATH')) exit;

// Prevent concurrent processing of the same attachment, including metadata regeneration and manual actions.
function avir_rnw_media_lock($id) {
    $key='avir_rnw_lock_'.(int)$id; $value=time().':'.wp_generate_password(24,false,false);
    // Never steal a possibly active lock. A crashed request can be cleared by an administrator after inspection.
    return add_option($key,$value,'','no')?$value:false;
}
function avir_rnw_media_unlock($id,$token) {
    $key='avir_rnw_lock_'.(int)$id;
    if (get_option($key)===$token) delete_option($key);
}
function avir_rnw_media_paths($id,$metadata) {
    $main=get_attached_file($id); if (!avir_rnw_is_local_image($main)) return array();
    $paths=array(basename($main)=>$main); $dir=trailingslashit(dirname($main));
    $sizes=isset($metadata['sizes'])&&is_array($metadata['sizes'])?$metadata['sizes']:array();
    if (!empty($metadata['original_image'])) $sizes[]=array('file'=>$metadata['original_image']);
    foreach ($sizes as $size) {
        if (!is_array($size)||empty($size['file'])||!is_string($size['file'])||basename($size['file'])!==$size['file']) continue;
        $file=$dir.$size['file']; if (avir_rnw_is_local_image($file)) $paths[$size['file']]=$file;
    }
    return $paths;
}
function avir_rnw_media_hash($path) {
    return avir_rnw_is_local_image($path)?hash_file('sha256',$path):false;
}
function avir_rnw_media_marked($id,$path) {
    $records=get_post_meta($id,'_avir_rnw_watermarked_files',true);
    $hash=avir_rnw_media_hash($path);
    return $hash&&is_array($records)&&isset($records[basename($path)])&&is_string($records[basename($path)])&&hash_equals($records[basename($path)],$hash);
}
function avir_rnw_media_mark($id,$path) {
    $hash=avir_rnw_media_hash($path); if (!$hash) return false;
    $records=get_post_meta($id,'_avir_rnw_watermarked_files',true); if (!is_array($records)) $records=array();
    $records[basename($path)]=$hash;
    return update_post_meta($id,'_avir_rnw_watermarked_files',$records)!==false || get_post_meta($id,'_avir_rnw_watermarked_files',true)===$records;
}
function avir_rnw_media_identity($id) {
    $path=get_attached_file($id); $root=wp_get_upload_dir();
    if (!avir_rnw_is_local_image($path)||empty($root['basedir'])) return '';
    return substr(realpath($path),strlen(rtrim(realpath($root['basedir']),DIRECTORY_SEPARATOR))+1);
}
function avir_rnw_media_backup($id,$meta) {
    $paths=avir_rnw_media_paths($id,$meta); if (!$paths) return false;
    $existing=get_post_meta($id,'_avir_rnw_original_manifest',true);
    if (is_array($existing)) {
        // Never silently replace the first retained originals or process an unbacked new derivative.
        if (empty($existing['files']) || empty($existing['identity']) || $existing['identity']!==avir_rnw_media_identity($id) || array_diff_key($paths,$existing['files'])) return false;
        foreach ($paths as $name=>$path) if (avir_rnw_media_backup_bytes($id,$existing['files'][$name])===false) return false;
        return true;
    }
    $total=0; $actual_total=0; $files=array(); $token=wp_generate_password(20,false,false); $keys=array();
    foreach ($paths as $name=>$path) {
        $size=filesize($path); if (!@getimagesize($path)||!$size||$size>8*1024*1024||$total+$size>8*1024*1024) return false;
        $total+=$size;
    }
    foreach ($paths as $name=>$path) {
        $bytes=file_get_contents($path,false,null,0,8*1024*1024+1); if (!is_string($bytes) || $actual_total+strlen($bytes)>8*1024*1024) { foreach ($keys as $key) delete_option($key); return false; }
        $actual_total+=strlen($bytes);
        $files[$name]=array('hash'=>hash('sha256',$bytes),'size'=>strlen($bytes),'chunks'=>array());
        foreach (str_split($bytes,384*1024) as $chunk) {
            $key='avir_rnw_original_'.(int)$id.'_'.$token.'_'.count($keys);
            $encoded=base64_encode($chunk);
            if (!add_option($key,$encoded,'','no')) { foreach ($keys as $old) delete_option($old); return false; }
            $keys[]=$key; $files[$name]['chunks'][]=$key;
        }
    }
    $manifest=array('schema'=>1,'identity'=>avir_rnw_media_identity($id),'files'=>$files,'metadata'=>$meta,'total'=>$actual_total,'time'=>time());
    if (!add_post_meta($id,'_avir_rnw_original_manifest',wp_slash($manifest),true)) { foreach ($keys as $key) delete_option($key); return false; }
    return true;
}
function avir_rnw_media_backup_bytes($id,$file) {
    if (!is_array($file)||empty($file['chunks'])||!is_array($file['chunks'])||count($file['chunks'])>24||empty($file['hash'])||!is_string($file['hash'])||!isset($file['size'])) return false;
    $bytes='';
    foreach ($file['chunks'] as $key) {
        if (!is_string($key)||!preg_match('/\Aavir_rnw_original_'.(int)$id.'_[A-Za-z0-9]{20}_[0-9]+\z/D',$key)) return false;
        $value=get_option($key); $chunk=is_string($value)?base64_decode($value,true):false;
        if ($chunk===false||strlen($chunk)>384*1024||strlen($bytes)+strlen($chunk)>8*1024*1024) return false;
        $bytes.=$chunk;
    }
    return strlen($bytes)===(int)$file['size']&&hash_equals($file['hash'],hash('sha256',$bytes))?$bytes:false;
}
function avir_rnw_media_restore($id) {
    $manifest=get_post_meta($id,'_avir_rnw_original_manifest',true);
    if (!is_array($manifest)||empty($manifest['files'])||!isset($manifest['schema'],$manifest['metadata'])||$manifest['schema']!==1) return false;
    $current=wp_get_attachment_metadata($id); $paths=avir_rnw_media_paths($id,$current);
    // Do not recreate deleted files or overwrite unrelated paths after an image was moved/replaced.
    if (!$paths||empty($manifest['identity'])||$manifest['identity']!==avir_rnw_media_identity($id)||array_diff_key($manifest['files'],$paths)||array_diff_key($paths,$manifest['files'])) return false;
    $staged=array(); $rollback=array(); $done=array(); $permissions=array(); $ok=false;
    try {
        foreach ($manifest['files'] as $name=>$file) {
            $bytes=avir_rnw_media_backup_bytes($id,$file); if ($bytes===false) return false;
            $path=$paths[$name]; $tmp=avir_rnw_processing_temp($path); if (!$tmp) return false;
            $staged[$name]=$tmp;
            if (file_put_contents($tmp,$bytes,LOCK_EX)!==strlen($bytes)||!@getimagesize($tmp)) return false;
            $copy=avir_rnw_processing_temp($path); if (!$copy) return false;
            $rollback[$name]=$copy;
            if (!copy($path,$copy)) return false;
            $permissions[$name]=fileperms($path);
        }
        foreach ($staged as $name=>$tmp) { if (!avir_rnw_atomic_replace($tmp,$paths[$name])) return false; $done[]=$name; if ($permissions[$name]!==false && !avir_rnw_local_permissions($paths[$name],$permissions[$name]&0777)) return false; }
        // Suppress the processing hook during metadata restoration. WordPress's other metadata filters still run.
        $updated=wp_update_attachment_metadata($id,$manifest['metadata']);
        if (!$updated && wp_get_attachment_metadata($id)!=$manifest['metadata']) return false;
        delete_post_meta($id,'_avir_rnw_watermarked_files');
        delete_post_meta($id,'_avir_rnw_last_processing');
        $ok=true; return true;
    } finally {
        if (!$ok && $done) {
            foreach ($done as $name) if (!avir_rnw_atomic_replace($rollback[$name],$paths[$name])) { avir_rnw_error('restore-rollback'); unset($rollback[$name]); } elseif ($permissions[$name]!==false) avir_rnw_local_permissions($paths[$name],$permissions[$name]&0777);
            wp_update_attachment_metadata($id,$current);
        }
        foreach (array_merge($staged,$rollback) as $tmp) if (is_file($tmp)) wp_delete_file($tmp);
    }
}
function avir_rnw_media_discard_backup($id) {
    $manifest=get_post_meta($id,'_avir_rnw_original_manifest',true);
    if (!is_array($manifest)||empty($manifest['files'])) return;
    foreach ($manifest['files'] as $file) if (!empty($file['chunks'])&&is_array($file['chunks'])) foreach ($file['chunks'] as $key) if (is_string($key)&&preg_match('/\Aavir_rnw_original_'.(int)$id.'_[A-Za-z0-9]{20}_[0-9]+\z/D',$key)) delete_option($key);
    delete_post_meta($id,'_avir_rnw_original_manifest');
}
add_action('delete_attachment','avir_rnw_media_discard_backup');
function avir_rnw_media_excluded($id) { return get_post_meta($id,'_avir_rnw_exclude_processing',true)==='1'; }
function avir_rnw_media_processing($meta,$id,$output='update_meta') {
    if (!wp_attachment_is_image($id)) return $meta;
    if (avir_rnw_media_excluded($id)) return $output==='batch'?array():$meta;
    if (!get_option('avir_resize_enable')&&!get_option('avir_watermark_enable')&&!get_option('avir_alt_from_filename')) return $meta;
    if (!get_option('avir_resize_enable')&&!get_option('avir_watermark_enable')) return avir_rnw_process_upload_inner($meta,$id,$output);
    $lock=avir_rnw_media_lock($id); if (!$lock) return $output==='batch'?array():$meta;
    try {
        $paths=avir_rnw_media_paths($id,is_array($meta)&&!empty($meta['file'])?$meta:wp_get_attachment_metadata($id));
        $before=0; foreach ($paths as $path) $before+=(int)filesize($path);
        if (get_option('avir_rnw_keep_originals')&&(get_option('avir_resize_enable')||get_option('avir_watermark_enable'))&&$paths) {
            $original_meta=is_array($meta)&&!empty($meta['file'])?$meta:wp_get_attachment_metadata($id);
            if (!is_array($original_meta)||!avir_rnw_media_backup($id,$original_meta)) { update_post_meta($id,'_avir_rnw_last_processing',array('state'=>'backup-skipped','time'=>time())); return $output==='batch'?array():$meta; }
        }
        $result=avir_rnw_process_upload_inner($meta,$id,$output);
        $after=0; foreach ($paths as $path) { clearstatcache(true,$path); if (is_file($path)) $after+=filesize($path); }
        if ($paths && ($before!==$after || $output==='batch' && !empty($result['file']))) { update_post_meta($id,'_avir_rnw_last_processing',array('state'=>'processed','before'=>$before,'after'=>$after,'time'=>time())); }
        return $result;
    } finally { avir_rnw_media_unlock($id,$lock); }
}
add_filter('attachment_fields_to_edit','avir_rnw_media_fields',10,2);
function avir_rnw_media_fields($fields,$post) {
    if (!current_user_can('edit_post',$post->ID)||!wp_attachment_is_image($post->ID)) return $fields;
    $fields['avir_rnw_exclude']=array('label'=>__('AVIR processing exclusion','avir-image-resize-watermark-optimize'),'input'=>'html','html'=>'<label><input type="checkbox" name="attachments['.(int)$post->ID.'][avir_rnw_exclude]" value="1" '.checked(avir_rnw_media_excluded($post->ID),true,false).'> '.esc_html__('Skip automatic and manual AVIR processing for this image','avir-image-resize-watermark-optimize').'</label><input type="hidden" name="attachments['.(int)$post->ID.'][avir_rnw_exclude_present]" value="1">');
    return $fields;
}
add_filter('attachment_fields_to_save','avir_rnw_media_save_fields',10,2);
function avir_rnw_media_save_fields($post,$attachment) {
    if (!empty($attachment['avir_rnw_exclude_present'])&&!empty($post['ID'])&&current_user_can('edit_post',$post['ID'])&&wp_attachment_is_image($post['ID'])) update_post_meta($post['ID'],'_avir_rnw_exclude_processing',isset($attachment['avir_rnw_exclude'])&&$attachment['avir_rnw_exclude']==='1'?'1':'0');
    return $post;
}
add_filter('media_row_actions','avir_rnw_media_row',10,2);
function avir_rnw_media_row($actions,$post) {
    if (current_user_can('manage_options')&&current_user_can('edit_post',$post->ID)&&wp_attachment_is_image($post->ID)) $actions['avir_rnw_process']='<a href="'.esc_url(add_query_arg('avir_image_id',$post->ID,admin_url('admin.php?page='.AVIR_RNW_ADMIN_PGT_SETTINGS.'-media'))).'">'.esc_html__('AVIR image tools','avir-image-resize-watermark-optimize').'</a>';
    return $actions;
}
function avir_rnw_media_page() {
    if (!current_user_can('manage_options')) return;
    $id=isset($_GET['avir_image_id'])&&is_scalar($_GET['avir_image_id'])?absint($_GET['avir_image_id']):0;
    if (!$id||!current_user_can('edit_post',$id)||!wp_attachment_is_image($id)) wp_die(esc_html__('Choose an image from Media Library List view.','avir-image-resize-watermark-optimize'));
    $message='';
    if (isset($_POST['avir_media_action'])&&is_string($_POST['avir_media_action'])) {
        check_admin_referer('avir_rnw_media_'.$id);
        $action=sanitize_key(wp_unslash($_POST['avir_media_action']));
        if ($action==='unlock' && isset($_POST['avir_confirm_unlock']) && $_POST['avir_confirm_unlock']==='1') {
            $stale=get_option('avir_rnw_lock_'.$id);
            if (is_string($stale)&&preg_match('/\A([0-9]+):[A-Za-z0-9]+\z/D',$stale,$match)&&time()-(int)$match[1]>3600) { avir_rnw_media_unlock($id,$stale); $message=__('Stale lock cleared. Check the image and backup before processing again.','avir-image-resize-watermark-optimize'); }
        } elseif ($action==='process' && isset($_POST['avir_confirm_process']) && $_POST['avir_confirm_process']==='1') {
            $result=avir_rnw_process_upload(array(),$id,'batch');
            $message=!empty($result['file'])?__('Image processing completed. Inspect the image and its sizes.','avir-image-resize-watermark-optimize'):__('No image changes were confirmed. Check exclusions, enabled settings, GD support, size limits and backup status.','avir-image-resize-watermark-optimize');
        } elseif ($action==='discard' && isset($_POST['avir_confirm_discard']) && $_POST['avir_confirm_discard']==='1') {
            $lock=avir_rnw_media_lock($id);
            if ($lock) { try { avir_rnw_media_discard_backup($id); $message=__('Retained backup removed. Current image files were not changed.','avir-image-resize-watermark-optimize'); } finally { avir_rnw_media_unlock($id,$lock); } }
        } elseif ($action==='restore' && isset($_POST['avir_confirm_restore']) && $_POST['avir_confirm_restore']==='1') {
            $lock=avir_rnw_media_lock($id);
            if ($lock) { try { $ok=avir_rnw_media_restore($id); } finally { avir_rnw_media_unlock($id,$lock); } } else $ok=false;
            $message=$ok?__('Retained image files and metadata restored.','avir-image-resize-watermark-optimize'):__('Restoration could not be completed. Check file paths and your external backup before retrying.','avir-image-resize-watermark-optimize');
        }
    }
    echo '<div class="wrap"><h1>'.esc_html__('AVIR image tools','avir-image-resize-watermark-optimize').' #'.(int)$id.'</h1><p><a href="'.esc_url(admin_url('upload.php')).'">'.esc_html__('Return to Media Library','avir-image-resize-watermark-optimize').'</a></p>';
    if ($message) echo '<div class="notice notice-info inline"><p>'.esc_html($message).'</p></div>';
    echo wp_kses_post(wp_get_attachment_image($id,'medium'));
    $state=get_post_meta($id,'_avir_rnw_last_processing',true);
    if (is_array($state)&&$state['state']==='processed') echo '<p>'.esc_html(sprintf(
        /* translators: 1: Total file size before processing. 2: Total file size after processing. */
        __('Last measured files: %1$s before, %2$s after.','avir-image-resize-watermark-optimize'),size_format($state['before']),size_format($state['after']))).'</p>';
    elseif (is_array($state)&&$state['state']==='backup-skipped') echo '<p>'.esc_html__('Processing was skipped because an original backup could not be created or no longer covers all files.','avir-image-resize-watermark-optimize').'</p>';
    echo '<p>'.esc_html__('Processing applies the currently saved resizing and watermark settings. Images processed before version 1.4.4 may already contain watermarks which cannot be detected. Back up your files first.','avir-image-resize-watermark-optimize').'</p><form method="post">'; wp_nonce_field('avir_rnw_media_'.$id); echo '<input type="hidden" name="avir_media_action" value="process"><p><label><input type="checkbox" name="avir_confirm_process" value="1" required> '.esc_html__('Apply the saved settings to these image files','avir-image-resize-watermark-optimize').'</label></p>'; submit_button(__('Process this image','avir-image-resize-watermark-optimize')); echo '</form>';
    if (get_post_meta($id,'_avir_rnw_original_manifest',true)) { echo '<p>'.esc_html__('Restore replaces the current image and its recorded sizes with the retained files. It also restores the saved attachment metadata. Existing image edits may be lost.','avir-image-resize-watermark-optimize').'</p><form method="post">'; wp_nonce_field('avir_rnw_media_'.$id); echo '<input type="hidden" name="avir_media_action" value="restore"><p><label><input type="checkbox" name="avir_confirm_restore" value="1" required> '.esc_html__('Replace the current files and metadata with the retained originals','avir-image-resize-watermark-optimize').'</label></p>'; submit_button(__('Restore retained originals','avir-image-resize-watermark-optimize'),'secondary'); echo '</form><form method="post">'; wp_nonce_field('avir_rnw_media_'.$id); echo '<input type="hidden" name="avir_media_action" value="discard"><p><label><input type="checkbox" name="avir_confirm_discard" value="1" required> '.esc_html__('I have a separate copy and want to delete the retained backup.','avir-image-resize-watermark-optimize').'</label></p>'; submit_button(__('Discard retained backup','avir-image-resize-watermark-optimize'),'secondary'); echo '</form>'; }
    $lock=get_option('avir_rnw_lock_'.$id);
    if (is_string($lock)&&preg_match('/\A([0-9]+):[A-Za-z0-9]+\z/D',$lock,$match)&&time()-(int)$match[1]>3600) { echo '<p>'.esc_html__('A processing lock is more than an hour old. Only clear it after confirming no processing request is still running.','avir-image-resize-watermark-optimize').'</p><form method="post">'; wp_nonce_field('avir_rnw_media_'.$id); echo '<input type="hidden" name="avir_media_action" value="unlock"><label><input type="checkbox" name="avir_confirm_unlock" value="1" required> '.esc_html__('No processing request is running','avir-image-resize-watermark-optimize').'</label>'; submit_button(__('Clear stale lock','avir-image-resize-watermark-optimize'),'secondary'); echo '</form>'; }
    echo '</div>';
}
