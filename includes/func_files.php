<?php
if (!defined('ABSPATH')) exit('EX06142370045');

################################################
# RECURSIVE DIR DELETE
################################################
function avir_rnw_is_local_file($path, $watermark_only=false) {
    if (!is_string($path) || $path==='' || !is_file($path) || is_link($path)) return false;
    $real=realpath($path);
    $upload=wp_get_upload_dir();
    if (!$real || empty($upload['basedir']) || !empty($upload['error'])) return false;
    $base=$upload['basedir'];
    $root=realpath($base);
    if (!$root || strpos($real,rtrim($root,DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR)!==0) return false;
    if (!$watermark_only) return true;
    // Read existing logos in either location; new writes use the current slug.
    foreach (array(AVIR_RNW_STORAGE_FOLDER,AVIR_RNW_PLUGIN_FOLDER) as $folder) {
        $allowed=realpath($base.'/'.$folder.'/images/watermark');
        if ($allowed && strpos($allowed,rtrim($root,DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR)===0 && strpos($real,rtrim($allowed,DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR)===0) return true;
    }
    return false;
}
function avir_rnw_is_local_image($path,$watermark_only=false) {
    return avir_rnw_is_local_file($path,$watermark_only) && in_array(strtolower(pathinfo($path,PATHINFO_EXTENSION)),array('jpg','jpeg','png'),true);
}

################################################
# IS IMAGE EXTENSTION SUPPORTED
################################################
/*	
	$filepath='wp-content/uploads/2023/07/img-JS-3600-300x300.png';
	$res=avir_rnw_is_supported_image_type($filepath);
	echo '<pre>'.print_r($res,1).'</pre>'; exit;	
*/	
function avir_rnw_is_supported_image_type($url,$exts=AVIR_RNW_SUPPORTED_IMG) {
	$output='';
	if ($url and $exts) {
		$ext=pathinfo($url,PATHINFO_EXTENSION);
		$ext=strtolower($ext);
		if ($ext) {
			$exts=avir_rnw_list_to_array($exts);
			if (is_array($exts) and in_array($ext,$exts)) $output=$ext;
		}
	}
	return $output;
}

################################################
# GET IMAGE SPECS BY IMAGE SIZE
################################################
/*						
	$res=avir_rnw_image_get_intermediate_size_plus($image_id=138,'large');
	echo '<pre>'.print_r($res,1).'</pre>'; exit;
*/						
function avir_rnw_image_get_intermediate_size_plus($image_id,$size) {
	$return=array('file'=>NULL,'width'=>NULL,'height'=>NULL,'mime-type'=>NULL,'path'=>NULL,'url'=>NULL);
	if ($image_id and $size) {
		$res=avir_rnw_get_existing_dirurl_path($image_id);
		$return=image_get_intermediate_size($image_id,$size);
		if (is_array($res) and is_array($return)) {
			$return['size']=trim($size);
			$return['path']=trim($res['subdir']);
			$return['upload_path']=$res['upload_path'];
			$return['upload_url']=$res['upload_url'];
		}
	}
	return $return;
}

################################################
# GET IMAGE UPLOAD FILE PATH AND URL
################################################
/*
	$res=avir_rnw_get_existing_dirurl_path(1392); // 97 (dated paths 2023/08/), 1392 (direct upload/)
	echo '<pre>'.print_r($res,1).'</pre>'; exit;
	exit;
*/
function avir_rnw_get_existing_dirurl_path($image_id) {
	$paths=array('subdir'=>'','full_path'=>'','url'=>'','upload_path'=>'','upload_url'=>'');
	$upload=wp_get_upload_dir();
	if (!empty($upload['error']) || empty($upload['basedir'])) return $paths;
	if ($image_id) {
		$r=wp_get_attachment_metadata($image_id);
		if (isset($r['file']) and $file=$r['file']) {
			$p=pathinfo($file);
			$filename=$p['basename'];
			if (isset($p['basename']) and isset($p['dirname'])) {
				$subdir=$p['dirname']==='.' ? '' : $p['dirname'];
				if (preg_match('~(^|/)\.\.(/|$)~', $subdir)) return $paths;
				if ($subdir) $subdir .='/';
			}
			$paths=array(
				'filename'=>	$filename,
				'subdir'=>		$subdir,
				'upload_path'=>	trailingslashit($upload['basedir']).$subdir,
				'upload_url'=>	trailingslashit($upload['baseurl']).$subdir,
			);
		}
	}
	return $paths;
}
################################################
# GET ALL WORDPRESS IMAGE SIZE TAGS
################################################
/*
	$res=avir_rnw_get_all_wp_image_size_tags(array('cronType'=>'twitter'));
	echo '<pre>'.print_r($res,1).'</pre>'; exit;
	exit;
*/	
function avir_rnw_get_all_wp_image_size_tags($input,$returnrs='sizes') {
	foreach ($input as $a=>$b) ${$a}=$b; unset($a,$b,$input); $output=array();
	
	$sizes='';
	if ($mode==1) {
		$sizes=array('full','original_image');
		$arr=get_intermediate_image_sizes();
		if (is_array($arr) and array_filter($arr)) {
			$sizes=array_merge($arr,$sizes);
		}
	}
	$output['sizes']=$sizes;
	
	if (isset($returnrs)) return $output[$returnrs]; else return $output;
}
################################################
# GET ORIGINAL FULL RESOLUTION UPLOADED FILE NAME & PATH
################################################
/*
	$res=avir_rnw_get_orig_uploaded_filepath_size(1392); // 97 (dated paths 2023/08/), 1392 (direct upload/)
	echo '<pre>'.print_r($res,1).'</pre>'; exit;
	exit;
*/	
function avir_rnw_get_orig_uploaded_filepath_size($image_id) {

	$orig_filepath=''; $img_width=0; $img_height=0; $filesize=0; $orig_img_fn='';
	if ($image_id) {
		$image_paths=avir_rnw_get_existing_dirurl_path($image_id); // 97, 1392, 1306
		$r=wp_get_attachment_metadata($image_id);
		if 	(isset($r['original_image']) and $v=$r['original_image']) {
			$orig_img_fn=basename($v);
		} elseif (isset($r['file']) and $v=$r['file']) {
			$orig_img_fn=basename($v);
		}
		if ($orig_img_fn && !empty($image_paths['upload_path']) && $path=$image_paths['upload_path']) {
			$orig_filepath=$path.$orig_img_fn;
			if (avir_rnw_is_local_image($orig_filepath) && ($info=@getimagesize($orig_filepath))) {
				list($img_width,$img_height)=$info;
				$filesize=filesize($orig_filepath);
			}
		}
	}
	return array('orig_filepath'=>$orig_filepath,'img_width'=>$img_width,'img_height'=>$img_height,'filesize'=>$filesize);
}


################################################
# PROCESS UPLOAD
################################################
/*	
	if (isset($_GET['debug']) and $_GET['debug']==1 and !$_POST) { 
		$res=avir_rnw_process_upload(array(),$imageID=1392); // 081223073017
		echo '<pre>--<br>'.print_r($res,1).'</pre>';	
		exit; 
	}
*/
function avir_rnw_process_upload($update_meta,$image_id,$output='update_meta') {
    return avir_rnw_media_processing($update_meta,$image_id,$output);
}
function avir_rnw_process_upload_inner($update_meta,$image_id,$output='update_meta') {
	if (!wp_attachment_is_image($image_id)) return $update_meta;
	if (!get_option('avir_resize_enable') and !get_option('avir_watermark_enable') and !get_option('avir_alt_from_filename')) {
		return $update_meta;
	}

	$return=array(); 


	if (!$image_id) {
		avir_rnw_error(61823080713,$update_meta,'image_id empty');
		return $update_meta;
	
	// Process resize/watermark
	} else {
		
        $path=get_attached_file($image_id);
        if (get_option('avir_alt_from_filename') && avir_rnw_is_local_file($path) && wp_get_image_mime($path) && ($output==='batch' || get_post_meta($image_id,'_wp_attachment_image_alt',true)==='')) {
            $source=avir_rnw_metadata_source($image_id,pathinfo($path,PATHINFO_FILENAME));
            if (avir_rnw_get_option_logic('avir_remove_ign_str_alt',1)) {
                foreach (array('avir_proc_rsz_ignore_str','avir_proc_wtm_ignore_str') as $option) {
                    $terms=avir_rnw_get_option_logic($option,1);
                    if ($terms) foreach (avir_rnw_list_to_array($terms) as $term) if ($term!=='') $source=str_replace($term,'',$source);
                }
            }
            $alt=avir_rnw_filename_label($source,!get_post_meta($image_id,'_avir_rnw_original_filename',true));
            $alt=avir_rnw_alt_with_affixes($alt,get_option('avir_alt_attr_prefix'),get_option('avir_alt_attr_suffix'),get_option('avir_alt_exact_affixes'));
            if ($alt!=='') update_post_meta($image_id,'_wp_attachment_image_alt',wp_slash(sanitize_text_field($alt)));
        }
        if (!get_option('avir_resize_enable') && !get_option('avir_watermark_enable')) return $output==='batch'?array():$update_meta;

		// Restrict image processing by size limits based on the originally uploaded image
		$r=avir_rnw_get_orig_uploaded_filepath_size($image_id);
		if ($r['filesize'] && ($srs_width=$r['img_width']) && ($srs_height=$r['img_height'])) {
			$_min_size=avir_rnw_get_option_logic('avir_proc_min_size',1); $_max_size=avir_rnw_get_option_logic('avir_proc_max_size',1);
			if ($_min_size and $srs_width and $srs_height) {
				if ($srs_width<$_min_size or $srs_height<$_min_size or $srs_width>$_max_size or $srs_height>$_max_size) {
					if ($srs_width<$_min_size or $srs_height<$_min_size) $exc_under=AVIR_RNW_P_IS_UNDER; else $exc_under=AVIR_RNW_W_EXCEEDS;
					$v=avir_rnw_ucfirst(AVIR_RNW_A_IMG_SIZE_EXCEEDSZ);
					$v=str_replace(
						array('%EXC_OR_UND%',   '%IMAGE_ID%',   '%DIMENSIONS%',   				'%MINSIZE%',   '%MAXIMUM%'),
						array($exc_under,       $image_id,      $srs_width.' x '.$srs_height,	$_min_size,		$_max_size),
						$v
					);
					$update_meta['image_size_warn']=$v;
					return $update_meta;
				}
			}
		}

		// Primary [full] scaled image 
		$img_source_path_name=get_attached_file($image_id);
		if (!avir_rnw_is_local_image($img_source_path_name)) {
			if ($output=='update_meta') {
				return $update_meta;
			} else { 
				avir_rnw_error(61823084032,$img_source_path_name,'image does not exist');
				return $update_meta;
			}
		}
		
		// Uploaded image data
		$r=pathinfo($img_source_path_name);
		$img_source_name_alt=	avir_rnw_metadata_source($image_id,trim($r['filename']));
		$img_source_ext=		strtolower($r['extension']);
		$img_meta_db_data=is_array($update_meta) && !empty($update_meta['file']) ? $update_meta : get_post_meta($image_id,'_wp_attachment_metadata',true);
		if (!is_array($img_meta_db_data)) $img_meta_db_data=array();
		$processed=false;
		$info=@getimagesize($img_source_path_name);
		if (!$info) return $update_meta;
		list($srs_width,$srs_height)=$info;
		if ($srs_width>AVIR_RNW_MAX_IMG_X_SIZE || $srs_height>AVIR_RNW_MAX_IMG_Y_SIZE) return $update_meta;

		// Allowed extensions
		if ($img_source_ext<>'jpeg' and $img_source_ext<>'jpg' and $img_source_ext<>'png') {
			return $update_meta;
		}
		
		// Enabled processing options
		$_resize_enabled=			get_option('avir_resize_enable');
		$_watermark_enabled=		get_option('avir_watermark_enable');
		$_avir_alt_from_filename=	get_option('avir_alt_from_filename');
		$_remove_ign_str_alt=		avir_rnw_get_option_logic('avir_remove_ign_str_alt',1);
		$_iIR=						avir_rnw_get_option_logic('avir_proc_rsz_ignore_str',1);
		$_iIW=						avir_rnw_get_option_logic('avir_proc_wtm_ignore_str',1);
		
		

		// Overlay and resize on upload only
		if (function_exists('imagecreatefromjpeg') && function_exists('imagecreatefrompng') && $img_source_path_name && ($_resize_enabled || $_watermark_enabled)) {
			$img_bin=NULL;
			if ($img_source_ext=='jpeg' or $img_source_ext=='jpg'){
				$img_bin=imagecreatefromjpeg($img_source_path_name);
			}

			if ($img_source_ext=='png'){
				$img_bin=@imagecreatefrompng($img_source_path_name);
				if (avir_rnw_is_image_resource($img_bin)) imagesavealpha($img_bin,true);
			}
			if (!avir_rnw_is_image_resource($img_bin)) return $update_meta;
			// Watermark
			$_wmP=get_option('avir_watermark_position');
			$_wmN=(int)get_option('avir_watermark_percentage');
			$_wmT=(int)get_option('avir_watermark_transparency');
			$_wmM=(int)get_option('avir_watermark_margin');
			$_wmU=(int)get_option('avir_watermark_upscale');
			$_imS=avir_rnw_get_option_logic('avir_proc_sizes_to_proccess',1);
			if ($r=avir_rnw_list_to_array(strtolower((string)$_imS))) $rtokens=$r; else $rtokens=array();

			$fn_ignore_watermark=0; $fn_ignore_resize=0;
			if ($v=$img_source_path_name) {
				$filename=basename($v);
				if ($v=$_iIW) {
					$r=avir_rnw_list_to_array($v);
					if (is_array($r) and array_filter($r)) {
						foreach ($r as $str) { if (strstr($filename,$str)) { $fn_ignore_watermark=1; break; } }
					}
				}
				
				if ($v=$_iIR) {
					$r=avir_rnw_list_to_array($v);
					if (is_array($r) and array_filter($r)) {
						foreach ($r as $str) { if (strstr($filename,$str)) { $fn_ignore_resize=1; break; } }
					}
				}
			}
			

            $text_settings=avir_rnw_text_options();
            $text_mode=$_watermark_enabled && $text_settings['mode']==='text';
            $text_primary_applied=false;
            $graphic_primary_applied=false;
            $already_watermarked=avir_rnw_media_marked($image_id,$img_source_path_name);
			if ($_watermark_enabled && $_wmP && ($_wmN || $text_mode) && $_wmT) {
				$r=get_option('avir_watermark_file');
				if (isset($r['file'])) $wtm_file=$r['file']; else $wtm_file=NULL;
                $watermark_ready=$text_mode ? ($text_settings['text']!=='' && avir_rnw_text_font_usable($text_settings)) : !empty($wtm_file);

				// Watermark the primary file creating image resource data
				if (!$_imS or (in_array('all',$rtokens) or in_array('full',$rtokens))) {

					if (!$already_watermarked && $fn_ignore_watermark==0 and $_watermark_enabled==1 and $watermark_ready) {
                        if ($text_mode) {
                            $text_primary_applied=avir_rnw_text_overlay($img_bin,$text_settings,$_wmP,$_wmM,$_wmT);
                        } else {
						$img_bin=avir_rnw_watermark_img_bin (
							$img_bin,$specs=array(
								'wm_file_path'=>	$wtm_file,
								'wm_position'=>		$_wmP,
								'wm_size_prc'=>		$_wmN,
								'wm_transpar'=>		$_wmT,
								'wm_edge_marg'=>	$_wmM,
								'wm_size_upsc'=>	$_wmU,
								'img_x_size'=>		$srs_width,
								'img_y_size'=>		$srs_height,
								'img_file_type'=>	$img_source_ext,
								'img_get_bin_only'=>$fn_ignore_watermark,
							), $graphic_primary_applied
						);
                        }
					}
				}
				
				// Watermark other versions without resizing
				if ($fn_ignore_watermark==0 && $watermark_ready) {
					$sizes=isset($img_meta_db_data['sizes']) && is_array($img_meta_db_data['sizes']) ? $img_meta_db_data['sizes'] : array();
					$full_path=trailingslashit(dirname($img_source_path_name));
					if ($full_path) {
						if (isset($img_meta_db_data['original_image']) and 
													(in_array('all',$rtokens) or in_array('original_image',$rtokens))) {
							$sizes['original_image']['file']=$img_meta_db_data['original_image'];
						}
						foreach ($sizes as $size_name=>$size_arr) {
							

							if (in_array('all',$rtokens) or in_array($size_name,$rtokens)) {
								if (!empty($size_arr['file']) && basename($size_arr['file'])===$size_arr['file']) $img_file_path=$full_path.$size_arr['file']; else continue;
								if (!avir_rnw_is_local_image($img_file_path) || realpath($img_file_path)===realpath($img_source_path_name) || avir_rnw_media_marked($image_id,$img_file_path)) continue;

								$size_result=avir_rnw_watermark_img_bin(
									NULL,$specs=array(
									'wm_file_path'=>	$text_mode ? '' : $wtm_file,
                                'wm_text_settings'=> $text_mode ? $text_settings : null,
									'wm_position'=>		$_wmP,
									'wm_size_prc'=>		$_wmN,
									'wm_transpar'=>		$_wmT,
									'wm_edge_marg'=>	$_wmM,
									'wm_size_upsc'=>	$_wmU,
									'img_file_path'=>	$img_file_path, // Triggers full processing and saving of file
									)
								);
								if ($size_result===true) {
                                    avir_rnw_media_mark($image_id,$img_file_path);
									$processed=true;
									if ($size_name!=='original_image') $img_meta_db_data['sizes'][$size_name]['filesize']=filesize($img_file_path);
								}
							}
						}
					}
				}
			}
			
			// Compress, resize and save image to file
			if (!$text_primary_applied && !$graphic_primary_applied && (!$_resize_enabled || $fn_ignore_resize==1)) {
                // Do not recompress an untouched primary image after a skipped text watermark.
                imagedestroy($img_bin);
            } elseif (avir_rnw_is_image_resource($img_bin)) {
				$srs_meta=		get_post_meta($image_id,'_wp_attachment_metadata',true);
				$max_width=		(int)	get_option('avir_resize_max_width');
				$max_height=	(int)	get_option('avir_resize_max_height');
				$quality=		(int)	get_option('avir_proc_img_quality');
				
				$interlace=		(int)	get_option('avir_proc_interlace_enable');
				$upscale=		(int)	$_wmU;
				
				// If meta size doesn't match actual image size, save new meta and resize image to file
				$bad_meta=false;
				if (isset($srs_meta['width']) and isset($srs_meta['height']) and $srs_width and $srs_height) {
					$bad_meta=($srs_meta['width']<>$srs_width or $srs_meta['height']<>$srs_height);
				}

				// Save image resource to file
				if ($bad_meta or ($max_width and $max_height and $srs_width and $srs_height and $quality)) {
					if (!$_resize_enabled or $fn_ignore_resize==1) { $max_width=$srs_width; $max_height=$srs_height;}
					$img_target_path_name=$img_source_path_name;
					$failed=avir_rnw_save_resize_image_data_to_file(
						$img_bin,
						$img_source_ext,$img_target_path_name,
						$srs_width,$srs_height,$max_width,$max_height,
						$quality,$interlace,$upscale
					);
					imagedestroy($img_bin);

					if (!empty($failed['failed'])) {
						avir_rnw_error(61823080713,$update_meta,'failed to save resized image');
						
					// Update metas after resize op
					} else {
						if ($text_primary_applied || $graphic_primary_applied || $already_watermarked) avir_rnw_media_mark($image_id,$img_source_path_name);
                        // Update primary image size and filesize data
						list($w,$h)=getimagesize($img_source_path_name);
						if ($w and $h) {
							$attributes=array('width'=>$w,'height'=>$h);
							if (file_exists($img_source_path_name)) {
								$attributes['filesize']=filesize($img_source_path_name);
							}
							$img_meta_db_data=array_replace_recursive($img_meta_db_data,$attributes);
							$processed=true;
						} else {
							avir_rnw_error(61823091208);
						} 
					}
				} elseif ($output<>'update_meta') {
					avir_rnw_error(61823091207);
				}
			} elseif ($output<>'update_meta') {
				avir_rnw_error(61823091207);
			}
		} elseif ($output<>'update_meta') {
			avir_rnw_error(61823084032,$img_source_path_name);
		}
	}
	if (!empty($processed)) {
		$update_meta=$img_meta_db_data;
		if ($output==='batch') wp_update_attachment_metadata($image_id,$update_meta);
	}
	if ($output==='batch') return !empty($processed) ? $update_meta : array();
	$return['update_meta']=$update_meta;
	if (isset($output)) return $return[$output]; else return $return;
}
################################################
# RESIZE, COMPRESS AND SAVE IMAGE DATA TO TILE
################################################
function avir_rnw_save_resize_image_data_to_file($image_data,$image_type,$target_path,$orig_width,$orig_height,$max_width,$max_height,$quality,$interlace,$upscale) {
    if (!avir_rnw_is_image_resource($image_data) || !avir_rnw_is_local_image($target_path) || !$orig_width || !$orig_height || !$max_width || !$max_height || !$quality) return array('failed'=>62023112623);
    $r=avir_rnw_proportional_image_resize($orig_width,$orig_height,$max_width,$max_height);
    $width=(int)$r[0]; $height=(int)$r[1];
    if ($width<1 || $height<1) return array('failed'=>62023112622);
    if ($orig_width!=$width || $orig_height!=$height) $image_data=imagescale($image_data,$width,$height);
    if (!avir_rnw_is_image_resource($image_data)) return array('failed'=>62023112622);
    $tmp=avir_rnw_processing_temp($target_path);
    if (!$tmp) return array('failed'=>62023112623);
    imageinterlace($image_data,(bool)$interlace);
    $ok=false;
    if ($image_type==='jpg' || $image_type==='jpeg') $ok=imagejpeg($image_data,$tmp,(int)$quality);
    elseif ($image_type==='png') { imagesavealpha($image_data,true); $ok=imagepng($image_data,$tmp); }
    if ($ok && filesize($tmp)>0 && @getimagesize($tmp)) {
        $permissions=fileperms($target_path);
        if ($permissions!==false) avir_rnw_local_permissions($tmp,$permissions & 0777);
        if (avir_rnw_atomic_replace($tmp,$target_path)) { clearstatcache(true,$target_path); return array(); }
    }
    if (is_file($tmp)) wp_delete_file($tmp);
    return array('failed'=>62023112620);
}

################################################
# UPLOAD WATERMARK IMAGE
################################################
function avir_rnw_upload_watermark_image($file_data=null) {
    if (!current_user_can('manage_options') || !current_user_can('upload_files')) return array('error'=>__('Your account does not have permission to upload a watermark.','avir-image-resize-watermark-optimize'));
    if (empty($file_data) || !is_array($file_data)) return array('error'=>__('No graphic was received. Select the file again.','avir-image-resize-watermark-optimize'));
    if (!isset($file_data['error'],$file_data['tmp_name']) || $file_data['error']!==UPLOAD_ERR_OK || !is_string($file_data['tmp_name']) || !is_uploaded_file($file_data['tmp_name'])) {
        $code=isset($file_data['error']) && is_int($file_data['error'])?$file_data['error']:-1;
        $reason=in_array($code,array(UPLOAD_ERR_INI_SIZE,UPLOAD_ERR_FORM_SIZE),true) ? __('The file is too large for your website. Choose a smaller logo and try again.','avir-image-resize-watermark-optimize') : ($code===UPLOAD_ERR_NO_FILE ? __('Select a logo file first.','avir-image-resize-watermark-optimize') : ($code===UPLOAD_ERR_PARTIAL ? __('The upload was interrupted. Select the file again and retry.','avir-image-resize-watermark-optimize') : __('Your website could not receive the logo. Try again. If this continues, contact your hosting provider.','avir-image-resize-watermark-optimize')));
        avir_rnw_error('watermark-upload-'.(int)$code);
        return array('error'=>$reason);
    }
    $info=@getimagesize($file_data['tmp_name']);
    if (!$info || !in_array($info[2],array(IMAGETYPE_JPEG,IMAGETYPE_PNG),true) || $info[0]<1 || $info[1]<1 || $info[0]>AVIR_RNW_MAX_IMG_X_SIZE || $info[1]>AVIR_RNW_MAX_IMG_Y_SIZE || $info[0]*$info[1]>12000000 || filesize($file_data['tmp_name'])>20*1024*1024) return array('error'=>__('Choose a JPEG or PNG up to 12 megapixels and 20 MB, within the server upload limit.','avir-image-resize-watermark-optimize'));
    $ext=$info[2]===IMAGETYPE_PNG ? '.png' : '.jpg';
    $file_data['name']='wm_blid_'.get_current_blog_id().$ext;
    $file_data['type']=$info[2]===IMAGETYPE_PNG ? 'image/png' : 'image/jpeg';
    if (!function_exists('wp_handle_upload')) require_once ABSPATH.'wp-admin/includes/file.php';
    add_filter('upload_dir','avir_rnw_watermark_upload_dir');
    try {
        $movefile=wp_handle_upload($file_data,array('test_form'=>false,'mimes'=>array('jpg|jpeg'=>'image/jpeg','png'=>'image/png')));
    } finally {
        remove_filter('upload_dir','avir_rnw_watermark_upload_dir');
    }
    if (is_array($movefile) && !empty($movefile['error']) && is_string($movefile['error'])) return array('error'=>$movefile['error']);
    if (!is_array($movefile) || empty($movefile['file']) || empty($movefile['url']) || !avir_rnw_is_local_image($movefile['file'],true)) return array('error'=>__('WordPress did not return a valid local watermark file.','avir-image-resize-watermark-optimize'));
    return $movefile;
}

################################################
# CREATE WATERMARK IMAGE FILES
################################################
# Scales down watermark image to reasonable size for processing speed
function avir_rnw_generate_watermark_files($source_wm_file_path,$wm_size_prc,$delete_create) {
    $dir=avir_rnw_watermark_upload_dir(array());
    if (!empty($dir['error']) || empty($dir['path'])) return array();
    if ($delete_create==='delete') {
        if (avir_rnw_is_local_image($source_wm_file_path,true)) {
            $hash=hash_file('sha256',$source_wm_file_path);
            if (basename($source_wm_file_path)!==AVIR_RNW_WATERM_FILE_TMPS) wp_delete_file($source_wm_file_path);
            if ($hash) foreach (glob($dir['path'].'/wm_temp-'.$hash.'-*') ?: array() as $file) { if (avir_rnw_is_local_image($file,true)) wp_delete_file($file); }
        }
        foreach (array('jpg','jpeg','png') as $ext) { $file=$dir['path'].'/'.AVIR_RNW_WATERM_FILE_TEMP.'.'.$ext; if (avir_rnw_is_local_image($file,true)) wp_delete_file($file); }
        return array();
    }
    if ($delete_create!=='create' || !avir_rnw_is_local_image($source_wm_file_path,true)) return array();
    $path=avir_rnw_watermark_cache($source_wm_file_path,$wm_size_prc);
    return $path ? array(strtolower(pathinfo($source_wm_file_path,PATHINFO_EXTENSION))=>$path) : array();
}
function avir_rnw_watermark_cache($source,$percentage) {
    if (!avir_rnw_is_local_image($source,true) || !function_exists('imagecreatetruecolor')) return false;
    $hash=hash_file('sha256',$source);
    if (!$hash) return false;
    $percentage=max(5,min(100,(int)$percentage));
    $ext=strtolower(pathinfo($source,PATHINFO_EXTENSION));
    $dir=avir_rnw_watermark_upload_dir(array());
    if (!empty($dir['error']) || empty($dir['path'])) return false;
    $file=$dir['path'].'/wm_temp-'.$hash.'-'.$percentage.'.'.$ext;
    if (avir_rnw_is_local_image($file,true) && @getimagesize($file)) return $file;
    if (is_link($file)) return false;
    $width=min(AVIR_RNW_MAX_WTM_X_SIZE,AVIR_RNW_MAX_IMG_X_SIZE*$percentage/100);
    $height=min(AVIR_RNW_MAX_WTM_Y_SIZE,AVIR_RNW_MAX_IMG_Y_SIZE*$percentage/100);
    return avir_rnw_resize_image_file($source,$file,$width,$height,100,0) ? $file : false;
}

################################################
# RESIZE IMAGE FILE
################################################
function avir_rnw_resize_image_file($source_path,$new_path,$maxWidth,$maxHeight,$quality,$interlace) {
    if (!avir_rnw_is_local_image($source_path,true) || is_link($new_path)) return false;
    $info=@getimagesize($source_path);
    if (!$info || $info[0]<1 || $info[1]<1) return false;
    $source_ext=strtolower(pathinfo($source_path,PATHINFO_EXTENSION));
    $target_ext=strtolower(pathinfo($new_path,PATHINFO_EXTENSION));
    $r=avir_rnw_proportional_image_resize($info[0],$info[1],$maxWidth,$maxHeight,0);
    $width=(int)$r[0]; $height=(int)$r[1];
    if ($width<1 || $height<1) return false;
    $source=$source_ext==='png' ? @imagecreatefrompng($source_path) : @imagecreatefromjpeg($source_path);
    if (!avir_rnw_is_image_resource($source)) return false;
    $dest=imagecreatetruecolor($width,$height);
    if (!avir_rnw_is_image_resource($dest)) return false;
    if ($source_ext==='png') { imagealphablending($dest,false); imagesavealpha($dest,true); }
    imageinterlace($dest,(bool)$interlace);
    if (!imagecopyresampled($dest,$source,0,0,0,0,$width,$height,$info[0],$info[1])) return false;
    $temp=avir_rnw_processing_temp($new_path);
    if (!$temp) return false;
    $ok=$target_ext==='png' ? imagepng($dest,$temp) : (in_array($target_ext,array('jpg','jpeg'),true) && imagejpeg($dest,$temp,(int)$quality));
    if ($ok && filesize($temp)>0 && @getimagesize($temp)) { avir_rnw_local_permissions($temp,0644); if (avir_rnw_atomic_replace($temp,$new_path)) return true; }
    if (is_file($temp)) wp_delete_file($temp);
    return false;
}

################################################
# PROCESS WATERMARK IMAGE
################################################
/*	
	// Apply watermark to an image file and save it
	avir_rnw_watermark_img_bin(
		NULL, 
		$specs=array(
			'wm_file_path'=>	'/home/websitei/public_html/CPANEL_USER/wp-content/uploads/image-resize-watermark-optimize/images/watermark/wm_blid_0.jpg',
			'wm_position'=>		BR, 	// Watermark position: CN, TL, TR, BL, BR
			'wm_size_prc'=>		50,		// Watermark size % of image
			'wm_transpar'=>		70,		// Watermark % transparency
			'wm_edge_marg'=>	1,		// Watermark edge % distance
			'wm_size_upsc'=>	1,		// Watermark size upscale
			'img_file_path'=>	'/home/useracc/public_html/wp-content/uploads/2023/06/img-PH-400-300x200.png'
		)
	);
	// Apply watermark to an image resource and output the resource
	avir_rnw_watermark_img_bin(
		$img_bin, 
		$specs=array(
			'wm_file_path'=>	'/home/websitei/public_html/CPANEL_USER/wp-content/uploads/image-resize-watermark-optimize/images/watermark/wm_blid_0.jpg',
			'wm_position'=>		BR, 	// Watermark position: CN, TL, TR, BL, BR
			'wm_size_prc'=>		50,		// Watermark size % of image
			'wm_transpar'=>		70,		// Watermark % transparency
			'wm_edge_marg'=>	1,		// Watermark edge % distance
			'wm_size_upsc'=>	1,		// Watermark size upscale
			'img_x_size'=>		400,	// Final image X size
			'img_y_size'=>		267,	// Final image H size
			'img_file_type'=>	'png',	// Final image Type: jpg, png
		)
	);
*/	
function avir_rnw_watermark_img_bin($image_bin,$specs,&$applied=null){
    $applied=false;

	foreach ($specs as $a=>$b) ${$a}=$b; unset($a,$b,$specs);
	$img_file_type=''; $wm_file_type=NULL; $watermark=NULL;
	if (!isset($img_file_path)) $img_file_path='';
	
	$skip_processed='';
	static $check_image_duplicates=array();
	
	$imgBasename=(!empty($img_file_path)) ? realpath($img_file_path) : '';
	if (!empty($imgBasename)) {
		if (!empty($check_image_duplicates[$imgBasename])) $skip_processed=$imgBasename;
		$check_image_duplicates[$imgBasename]=1;
	}
	
	// Read source image file specs
	if ($img_file_path && !avir_rnw_is_local_image($img_file_path)) return NULL;
	if ($v=$img_file_path and file_exists($v)) {
		$p=pathinfo($v);
		$img_file_type=strtolower($p['extension']);
		list($img_x_size,$img_y_size)=getimagesize($v);
		if ($img_file_type=='jpeg' or $img_file_type=='jpg') {
			$image_bin=imagecreatefromjpeg($v);
		} elseif ($img_file_type=='png') {
			$image_bin=@imagecreatefrompng($v);
		}
		if (!avir_rnw_is_image_resource($image_bin)) return NULL;
	
	} elseif (avir_rnw_is_image_resource($image_bin)) {
		$img_x_size=imagesx($image_bin);
		$img_y_size=imagesy($image_bin);
	}

	// Text mode uses a separate renderer; the graphic path below is unchanged.
    $text_merge=false;
    if (empty($skip_processed) && !empty($wm_text_settings)) {
        $text_merge=avir_rnw_text_overlay($image_bin,$wm_text_settings,$wm_position,$wm_edge_marg,$wm_transpar);
    }

    // Preview only: the authenticated handler has validated the source. No cached file is written.
    if (!empty($wm_preview_source) && avir_rnw_is_image_resource($image_bin)) {
        $info=@getimagesize($wm_preview_source);
        if (!$info || !in_array($info[2],array(IMAGETYPE_PNG,IMAGETYPE_JPEG),true)) return $image_bin;
        $source=$info[2]===IMAGETYPE_PNG ? @imagecreatefrompng($wm_preview_source) : @imagecreatefromjpeg($wm_preview_source);
        if (!avir_rnw_is_image_resource($source)) return $image_bin;
        $r=avir_rnw_proportional_image_resize($info[0],$info[1],min(AVIR_RNW_MAX_WTM_X_SIZE,AVIR_RNW_MAX_IMG_X_SIZE*$wm_size_prc/100),min(AVIR_RNW_MAX_WTM_Y_SIZE,AVIR_RNW_MAX_IMG_Y_SIZE*$wm_size_prc/100),0);
        $cache=avir_rnw_text_canvas(max(1,$r[0]),max(1,$r[1]));
        if (!$cache || !imagecopyresampled($cache,$source,0,0,0,0,imagesx($cache),imagesy($cache),$info[0],$info[1])) { imagedestroy($source); if ($cache) imagedestroy($cache); return $image_bin; }
        imagedestroy($source);
        $r=avir_rnw_proportional_image_resize($info[0],$info[1],(int)($img_x_size*$wm_size_prc/100),(int)($img_y_size*$wm_size_prc/100),$wm_size_upsc);
        $watermark=avir_rnw_text_canvas(max(1,$r[0]),max(1,$r[1]));
        if (!$watermark || !imagecopyresampled($watermark,$cache,0,0,0,0,imagesx($watermark),imagesy($watermark),imagesx($cache),imagesy($cache))) { imagedestroy($cache); if ($watermark) imagedestroy($watermark); return $image_bin; }
        imagedestroy($cache);
    }

	// Read watermark image file specs
	if (empty($skip_processed) and !empty($wm_file_path) and $v=$wm_file_path and avir_rnw_is_local_image($v, true) and isset($img_y_size) and isset($img_y_size)) {
		$p=pathinfo($wm_file_path);
		$wm_file_type=strtolower($p['extension']);
		$wm_file_path_temp=avir_rnw_watermark_cache($wm_file_path,$wm_size_prc);
		if (!$wm_file_path_temp) return $image_bin;
		if (!($wm_info=@getimagesize($wm_file_path))) return $image_bin;
		list($wm_width,$wm_height)=$wm_info;
		$wm_ol_width=($img_x_size*$wm_size_prc)/100;
		$wm_ol_height=($img_y_size*$wm_size_prc)/100;
		$r=avir_rnw_proportional_image_resize((int)$wm_width,(int)$wm_height,(int)$wm_ol_width,(int)$wm_ol_height,$wm_size_upsc);
		$wm_ol_width=$r[0]; $wm_ol_height=$r[1];
	}

    // Create watermark overlay resource
    if (empty($skip_processed) && in_array($wm_file_type,array('jpg','jpeg','png'),true) && !empty($wm_file_path_temp) && is_readable($wm_file_path_temp) && !empty($wm_ol_width) && !empty($wm_ol_height)) {
        if ($wm_file_type=='png') {
        	$watermark=imagecreatefrompng($wm_file_path_temp);
		} else {
			$watermark=imagecreatefromjpeg($wm_file_path_temp);
		}
		if (!avir_rnw_is_image_resource($watermark)) return $image_bin;
		$dst=imagecreatetruecolor((int)$wm_ol_width,(int)$wm_ol_height);
		 // preserve transparency
		if ($wm_file_type=='png') {
			imagecolortransparent($dst, imagecolorallocatealpha($dst,0,0,0,127));
			imagealphablending($dst,false);
			imagesavealpha($dst,true);
		}
		imagecopyresampled($dst,$watermark,0,0,0,0,(int)$wm_ol_width,(int)$wm_ol_height,imagesx($watermark),imagesy($watermark));			
		$watermark=$dst;
	}

	// Position the overlay
	$merge_success=$text_merge;
	if (empty($skip_processed) and $watermark and avir_rnw_is_image_resource($image_bin)) {
		$img_w=imagesx($image_bin);
		$img_h=imagesy($image_bin);
		$wtm_w=imagesx($watermark);
		$wtm_h=imagesy($watermark);
		if ($wm_position=='CN') {
			$img_x=($img_w/2)-($wtm_w/2); $img_y=($img_h/2)-($wtm_h/2);
		} elseif ($wm_position=='TR') {
			$img_x=(100-$wm_edge_marg)/100*$img_w-$wtm_w; $img_y=$wm_edge_marg/100*$img_h;
		} elseif ($wm_position=='TL') {
			$img_x=$wm_edge_marg/100*$img_w; $img_y=$wm_edge_marg/100*$img_h;
		} elseif ($wm_position=='BL') {
			$img_x=$wm_edge_marg/100*$img_w; $img_y=(100-$wm_edge_marg)/100*$img_h-$wtm_h;
		} elseif ($wm_position=='BR') {
			$img_x=(100-$wm_edge_marg)/100*$img_w-$wtm_w; $img_y=(100-$wm_edge_marg)/100*$img_h-$wtm_h;
		}
		if (!isset($img_x,$img_y)) return $image_bin;
		$merge_success=imagecopymerge($image_bin,$watermark,(int)$img_x,(int)$img_y,0,0,(int)$wtm_w,(int)$wtm_h,$wm_transpar);
	}
	
	$applied=(bool)$merge_success;
    // Compress, resize and save image to file
	if ($merge_success && $img_file_path) {
		$upscale=		(int)0;
		$quality=		(int)get_option('avir_proc_img_quality');
		$interlace=		(int)get_option('avir_proc_interlace_enable');
		$state=avir_rnw_save_resize_image_data_to_file(
			$image_bin,$img_file_type,$img_file_path,(int)$img_x_size,(int)$img_y_size,(int)$img_x_size,(int)$img_y_size,$quality,$interlace,$upscale
		);
        if (!empty($wm_text_settings)) imagedestroy($image_bin);
		return empty($state['failed']);
	}
    if (!empty($wm_text_settings) && $img_file_path) {
        if (avir_rnw_is_image_resource($image_bin)) imagedestroy($image_bin);
        return false;
    }
	return $image_bin;
}
#########################################################################################
 # READ AND WRITE FILES # SAVE TO FILE # READ FILE
#########################################################################################

################################################
# WRITE PLUGIN DB SETTINGS TO BACKUP FILE
################################################
/*
	$res=avir_rnw_save_plugin_config(array(
		'backup_filepath'=>AVIR_RNW_PLUGIN_BACKUP_PATH.AVIR_RNW_PLUGIN_DB_BACKUP_FL[0].AVIR_RNW_PLUGIN_DB_BACKUP_FL[1])
	);
	echo '<pre>'.print_r($res,1).'</pre>'; exit;
	exit;
*/	
function avir_rnw_save_plugin_config($input,$returnrs=NULL) {
	foreach ($input as $a=>$b) ${$a}=$b; unset($a,$b,$input); $output=array();
	$json=NULL;;
	$output['write_success']=0;
	$output['json_data']='';
	$db_options=array();
	$r=avir_rnw_settings_defaults($mode=5);
	if (is_array($r) and isset($r['defaults']) and array_filter($r['defaults']) and $arr=$r['defaults']) {
		foreach ($arr as $k=>$v) {
			$db_options[$k]=get_option($k);
		}
		if (is_array($r) and isset($r['defaults']) and array_filter($r['defaults']) and $arr=$r['defaults']) {
			$json=json_encode($db_options,JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
			$output['json_data']=$json;
			$snapshots=get_option('avir_rnw_config_backup',array());
			if (!is_array($snapshots)) $snapshots=array();
			$snapshots[AVIR_RNW_PLG_VERSION]=$db_options;
			$res=update_option('avir_rnw_config_backup',$snapshots,false);
			if (!$res && get_option('avir_rnw_config_backup') === $snapshots) $res=true;
			if ($res) $output['write_success']=1;
			$output['json_data']=$json;
		}
	}
	if (isset($returnrs)) return $output[$returnrs]; else return $output;
}

#########################################################################################	
// TEXT NEW LINES TO ARRAY
#########################################################################################	
function avir_rnw_array_from_new_lines($text) {
	$output=array();
	if ($text) {
		$lines=str_replace("\n\r","\n",$text);
		$array=explode("\n",$lines);
		if (is_array($array) and array_filter($array)) {
			//$array=array_map('rtrim', $array); $array=array_filter($array);
			$output=array_values($array);
		}
	}
	return $output;
}
################################################
# ENABLE/DISABLE CSS CLASSES
################################################
/*	
	// on_off: 	1-enable, 2-disable -> Can be overriden by #on or #off suffix prepended to classes:
				'edit_tags'=>array('AvirCM,h1#off','AvirCM,h2#on')
	
	$res=avir_enable_disable_css_classes(array(
		'on_off'=>2, 'write_file'=>0, 'load_reset'=>0, 'ch_token'=>'_disbl_tag',
		'css_file'=>AVIR_RNW_PLUGIN_DIR.AVIR_RNW_FILEPATH_CSSM_FRT,
		'css_file_reset'=>AVIR_RNW_PLUGIN_DIR.AVIR_RNW_FILEPATH_CSSM_FRR,
		'edit_tags'=>array('AvirCM,h1','AvirCM,h2')
	));
	echo '<pre>'.print_r($res['css_mods'],1).'</pre>';
	echo '<pre>'.print_r($res['css_text'],1).'</pre>';
	exit;
*/

################################################
# BUILD ADDITIONAL MEDIA INFO COLUMN FOR MEDIA LIBRARY LIST
################################################
function avir_rnw_wp_medialib_get_media_id($columns) {
    $columns['show_id']=__('Media Info','avir-image-resize-watermark-optimize');
    return $columns;
} 
function avir_rnw_wp_medialib_inject_custom_column($columnName,$mediaID){
	$output=''; $x=' x ';
	if ($mediaID and $columnName=='show_id') {
		$output .='<b>'.AVIR_RNW_W_ID.':</b> '.absint($mediaID);
		$mediaID=absint($mediaID);
		$res=avir_rnw_get_image_sizes_by_id(array('image_id'=>$mediaID)); // 138
		$all_images=isset($res['image_list']) && is_array($res['image_list']) ? $res['image_list'] : array();
        $v=array();
		if (isset($all_images['full']) and $v=$all_images['full'] and isset($v['width'])) {
			$s=absint($v['width']).$x.absint($v['height']).' (url)';
			$output .='<div><span class="avir-medialib-sizehead">'.avir_rnw_ucfirst(AVIR_RNW_W_SIZE).':</span> '.esc_html($v['size']).'</div>';
			$output .=''.avir_rnw_link_element($s,$v['url'],'_blank','class="avir-url-tip"').'';
		}
		if (!empty($v['filesize'])) {
			$output .='<br><span class="avir-media-fsize">'.size_format($v['filesize'],2).'</span>';
		}
		
		if (is_array($all_images) and array_filter($all_images)) {
			if (isset($all_images) and array_filter($all_images)) {
				$output .='<br>'.avir_rnw_link_element(avir_rnw_ucwords(AVIR_RNW_P_MORE_SIZES).' >','#0','_self','data-avir-toggle="szv_col_'.$mediaID.'"');
				$output .='<div id="szv_col_'.$mediaID.'" class="avir-medialib-ids" style="display:none;">';
				
				// Sort images by size
				$sort_im=array();
				foreach ($all_images as $size_name=>$data) {
					if (isset($data['width']) and $w=$data['width'] and isset($data['height']) and $h=$data['height']) {
						$sort_im[$w+$h]=array('size'=>$size_name, 'data'=>$data);
					}
				}
						
			
				
				// Build list
				if (array_filter($sort_im)) {
					ksort($sort_im);
					$i=0;
					foreach ($sort_im as $set) { $i++;
						$size=$set['size']; $data=$set['data'];
						if ($size==='full') continue;
						$output .='<div class="avir-medialib-sizeblock">';
						if (isset($data['width']) and isset($data['width'])) {
							if (1==2 and $i>1) $br='<br>'; else $br='';
							$s=absint($data['width']).$x.absint($data['height']).' (url)';
							$output .=$br.'<div class="avir-medialib-sizehead">'.esc_html(avir_rnw_ucfirst($size)).'</div>';
							$output .=''.avir_rnw_link_element($s,$data['url'],'_blank','class="avir-url-tip"').'';
						}
						if (isset($data['filesize'])) {
							$output .='<br><span class="avir-media-fsize">'.size_format($data['filesize'],2).'</span>';
						}
						$output .='</div>';
					}
				}
				$output .='</div>';
			}
		}
		$allowed=wp_kses_allowed_html('post');
        $allowed['a']['data-avir-toggle']=true;
        echo wp_kses($output,$allowed);
	}
}
function avir_rnw_wp_medialib_custom_column_css($hook) { // avir-url-tip
    if ($hook!=='upload.php') return;
    wp_enqueue_script('avir-rnw-media-admin',AVIR_RNW_PLUGIN_URL.'js/media-admin.js',array(),AVIR_RNW_PLG_VERSION,false);
    wp_enqueue_style('avir-rnw-media-admin',AVIR_RNW_PLUGIN_URL.'css/media-admin.css',array(),AVIR_RNW_PLG_VERSION);
}
function avir_rnw_wp_medialib_change_column_order($columns) {
	$array=array();
	if (is_array($columns) and $columns) {
		$before='author';
		foreach($columns as $k=>$v) {
			if ($k==$before){ 			// Move multiple columns
				$array['show_id']=''; 	//$column['author']='';
			}
			$array[$k]=$v;
		}
		if (array_filter($array)) $columns=$array;
	}
	return $columns;
}

################################################
# FIND AN AVAILABLE IMAGE SIZE CLOSE TO TARGET SIZE
################################################
/*
	// Gets all image sizes combined in one array and selects a target size if needed.
	$res=avir_rnw_get_image_sizes_by_id(array(
		'image_id'=>1378, // 138
		'target_size'=>array('target'=>1000,'range'=>150),
		//'target_size'=>array('target'=>AVIR_RNW_AVG_DYNAMIC_IS,'range'=>AVIR_RNW_AVG_DYNAMIC_TL),
		
		// This excludes third party themes generated sizes and allows WP generated sizes only
		//'wp_img_only'=>array('thumbnail','medium','medium_large','large','full','allow_dimensions_X_format'), 
		
	)); // 138
	echo '<pre>'.print_r($res,1).'</pre>'; exit;
	exit;
*/
function avir_rnw_get_image_sizes_by_id($input,$returnrs=NULL) {
	foreach ($input as $a=>$b) ${$a}=$b; unset($a,$b,$input); $output=array();
 
	if ($image_id) {
		$img_sizes=wp_get_attachment_metadata($image_id);
		$image_paths=array(); $image_list=array(); $selected_round=0; $selected_image=array();
		if (is_array($img_sizes) and array_filter($img_sizes)) {
			
			// Additional sizes
			if (isset($img_sizes['width']) and isset($img_sizes['height']) and 
																isset($img_sizes['file']) and isset($img_sizes['filesize'])) {
				$img_sizes['sizes']['full']=array(
					'file'=>		$img_sizes['file'],
					'width'=>		$img_sizes['width'],
					'height'=>		$img_sizes['height'],
					'mime-type'=>	'',
					'filesize'=>	$img_sizes['filesize'],
				);
				
				$img_subdir='';
				$image_path=avir_rnw_get_existing_dirurl_path($image_id); // 97 (dated paths 2023/08/), 1392 (direct upload/)
				if (isset($image_path['upload_path']) and $img_path=$image_path['upload_path']) {
					$img_subdir=$image_path['subdir'];
					if (isset($img_sizes['original_image']) and $filename=$img_sizes['original_image']) {
						$orig_filepath=$img_path.basename($filename);
						if (avir_rnw_is_local_image($orig_filepath) && ($info=@getimagesize($orig_filepath))) {
							list($img_width,$img_height)=$info;
							$filesize=filesize($orig_filepath);
							$img_sizes['sizes']['original_image']=array(
								'file'=>		$filename,
								'width'=>		$img_width,
								'height'=>		$img_height,
								'mime-type'=>	'',
								'filesize'=>	$filesize,
							);
						}
					}
				}
			}
			if (isset($img_sizes['sizes']) and array_filter($img_sizes['sizes'])) {
				$i=0;
				foreach ($img_sizes['sizes'] as $size=>$data) { $i++;
					if ($size and isset($wp_img_only) and is_array($wp_img_only) and array_filter($wp_img_only)) {
						$skip=0;
						if (!in_array($size,$wp_img_only)) {
							if (!(in_array('allow_dimensions_X_format',$wp_img_only) and avir_rnw_is_str_dimension_format($size))) continue;
						}
					}
					// Add primary image size
					if ($size==='full') {
						$image_filepath=$data;
						$image_filepath['file']=basename($data['file']);
						$url=wp_get_attachment_image_url($image_id,$size);
						$image_filepath['path']=$data['file'];
						$image_filepath['url']=$url;
					} elseif ($size==='original_image') {
						$image_filepath=$data;
						$image_filepath['path']=$img_subdir.basename($data['file']);
						$image_filepath['url']=AVIR_RNW_MEDIA_UPLOADS_URL.$image_filepath['path'];
					} else {
						$image_filepath=avir_rnw_image_get_intermediate_size_plus($image_id,$size);
						if (!is_array($image_filepath)) continue;
						$image_filepath['path'] .=basename($data['file']);
					}
					$image_filepath['size']=$size;
					$img_width=0; $img_height=0;
					if ($image_filepath) {
						if (isset($data['width'])) 	$img_width=$data['width'];
						if (isset($data['height'])) $img_height=$data['height'];
						$calc_size=$img_width+$img_height;
						if (!isset($image_paths[$calc_size])) {
							$filesize=0; $filepath=''; $ext=''; $s='';
							if (isset($image_filepath['path']) and $s=$image_filepath['path']) {
								$filepath=AVIR_RNW_MEDIA_UPLOADS_PATH.$s;
								if (avir_rnw_is_local_file($filepath)) {
									$filesize=filesize($filepath);
									$p=pathinfo($filepath);
									if (isset($p['extension'])) $ext=$p['extension'];
								}
							}
							$image_paths[$calc_size]=array(
								'file'=>	$data['file'],
								'ext'=>		$ext,
								'filepath'=>AVIR_RNW_MEDIA_UPLOADS_PATH.$s,
								'url'=>		$image_filepath['url'],
								'size'=>	$size,
								'width'=>	$img_width,
								'height'=>	$img_height,
								'filesize'=>$filesize,
							);
						}
					}
				}
				// Select target size as [selected_image]
				if (isset($target_size['target']) and is_array($image_paths) and array_filter($image_paths)) {
					ksort($image_paths);
					$img_arr=array();
					$min=(int)$target_size['target']-$target_size['range']; 
					$max=(int)$target_size['target']+$target_size['range']; 
					$i=0;
					// First round: Cycle through all sizes in ascending order until max allowed image size/exact target size is found
					foreach ($image_paths as $image) { $i++;
						if ($image['width'] and (
								(($image['width']==$target_size['target']) or ($image['width']>=$min and $image['width']<=$max)) or
								(($image['height']==$target_size['target']) or ($image['height']>=$min and $image['height']<=$max))
							)
						) {
							$selected_image=$image;
							$selected_round=1;
							if ($image['width']==$target_size['target']) break;
						}
					}
					// Second round: if no matching size found from first round, expand the min/max range per AVIR_RNW_AVG_DYNAMIC_AL
					if (!$selected_image and $s1=AVIR_RNW_AVG_DYNAMIC_AL[0] and $s2=AVIR_RNW_AVG_DYNAMIC_AL[1]) {
						foreach ($image_paths as $image) { $i++;
							if ($image['width'] and (
									 	($image['width']>=$s1 and $image['width']<=$s2) or
									 	($image['height']>=$s1 and $image['height']<=$s2)
									 )
								) {
								$selected_image=$image;
								$selected_round=2;
								break; // Stop if the minimum width is met. Remove to select the max allowed width image
							}
						}
					}
					// Third round: if no matching size found from second round, select first largest size under max size allowed
					if (!$selected_image and $arr=$image_paths and $s2=AVIR_RNW_AVG_DYNAMIC_AL[1]) {
						krsort($arr);
						foreach ($arr as $image) { $i++;
							if ( $image['width'] and ($image['width']<=$s2 or $image['height']<=$s2) ) {
								$selected_image=$image;
								$selected_round=3;
								break; // Stop if the minimum width is met. Remove to select the max allowed width image
							}
						}
					}
				}
				// Output by size string in array key
				if (is_array($image_paths) and array_filter($image_paths) and $arr=$image_paths) {
					ksort($arr);
					foreach ($arr as $image) { $i++;
						if (isset($image['size'])) $image_list[$image['size']]=$image;
					}
				}
			}
		}
	}
	$output['selected_round']=$selected_round;
	$output['selected_image']=$selected_image;
	$output['image_list']=$image_list;
	$output['image_paths']=$image_paths;
	if (isset($returnrs)) return $output[$returnrs]; else return $output;
}

################################################
# IS VAR AN IMAGE RESOURSE - is_resource() replacement for image bins
################################################
function avir_rnw_is_image_resource($image) {
    if (PHP_VERSION_ID >= 80000) {
        return $image instanceof GdImage;
    } else {
        return is_resource($image) && get_resource_type($image) === 'gd';
    }
}


?>