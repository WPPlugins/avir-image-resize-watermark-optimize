<?php
if (!defined('ABSPATH')) exit('EX06142370044');

################################################
# SET DEFAULT PATHS & SETTINGS
################################################
function avir_rnw_var_defaults($var) {
	if (!defined('AVIR_RNW_RD')) {
		define('AVIR_RNW_RD', 					__DIR__);
		define('AVIR_RNW_DS', 					DIRECTORY_SEPARATOR);
		define('AVIR_RNW_PLUGIN_DIR',			AVIR_RNW_PLUGIN_ROOTPATH); // plugin_dir_path(__DIR__));
		define('AVIR_RNW_PLUGIN_URL',			plugin_dir_url(__DIR__));
		define('AVIR_RNW_CUR_ADM_URL',			avir_rnw_current_admin_url());
		define('AVIR_RNW_ADMIN_AREA_URL',		get_admin_url());
		define('AVIR_RNW_SUPPORTED_IMG',		'jpg,jpeg,png');
		$bp='';$bu='';$sd='';$v=wp_get_upload_dir();if (false===$v['error']){$bp=$v['basedir'].'/';$bu=$v['baseurl'].'/';$sd=$v['subdir'].'/';}
		define('AVIR_RNW_MEDIA_UPLOADS_SUBD',	$sd);
		define('AVIR_RNW_MEDIA_UPLOADS_PATH',	$bp);
		define('AVIR_RNW_MEDIA_UPLOADS_URL',	$bu); // content_url().'/uploads/'
		define('AVIR_RNW_PLUGIN_INSTALL_DIR',	AVIR_RNW_PLUGIN_DIR);
		define('AVIR_RNW_PLUGIN_URLIMAGES',		AVIR_RNW_PLUGIN_URL.'images/');
		define('AVIR_RNW_WATERM_FILE_TMPS',		'avir-test-watermark-500x300.png');
		define('AVIR_RNW_WATERM_FILE_TEMP',		'wm_temp');
		define('AVIR_RNW_DEFAULT_GEN_TEXTSYMB',	'\-\/_:+()!?&=*%*,.'); // General text input validation symbols allowed
		define('AVIR_RNW_PLUGIN_FOLDER',		'image-resize-watermark-optimize'); // Read-only compatibility for previously saved logos.
        define('AVIR_RNW_STORAGE_FOLDER','avir-image-resize-watermark-optimize'); // New plugin-owned uploads.
		define('AVIR_RNW_PLUGIN_BACKUP_PATH',	AVIR_RNW_MEDIA_UPLOADS_PATH.AVIR_RNW_PLUGIN_FOLDER.'/backup/');
		define('AVIR_RNW_PLUGIN_DB_BACKUP_FL',	array('RNW_db_settings','.json'));
		define('AVIR_RNW_ADMIN_PGT_SETTINGS',	AVIR_RNW_STORAGE_FOLDER.'-settings'); // Settings page token
		define('AVIR_RNW_PLUGIN_SETTINGS_URL',	AVIR_RNW_ADMIN_AREA_URL.'admin.php?page='.AVIR_RNW_ADMIN_PGT_SETTINGS);
		define('AVIR_RNW_FILEPATH_CSSM_ADM',	'css/avir-wtm-res-admin.css');
		define('AVIR_RNW_FILEPATH_JSSM_ADM',	'js/avir-wtm-res-admin.js');
		define('AVIR_RNW_FILEPATH_CSSM_FRT',	'css/avir-wtm-res-frontend.css');
		define('AVIR_RNW_FILEPATH_CSSM_FRR',	'css/avir-wtm-res-frontend-reset.css');
		define('AVIR_RNW_FILEPATH_JSSM_FRT',	'js/avir-wtm-res-frontend.js');
		define('AVIR_RNW_IR_CL_DEFAULT',		'avir-cust');		// Custom default image class extension
		define('AVIR_RNW_IR_CL_LIGHBOX',		'avir-lbimg');		// Lightbox image class
		define('AVIR_RNW_IR_CL_IMG_TAG',		'-imgc');			// Custom default image class extension
		define('AVIR_RNW_IR_CL_CAP_CON',		'-capc');			// Custom default caption container class extension
		define('AVIR_RNW_IR_CL_CAP_TXT',		'-cap-text');		// Custom default caption text class extension
		
		// Default size attributes used by WP when rendering image class
		define('AVIR_RNW_IR_DEF_IMG_ST',		get_intermediate_image_sizes()); // WordPress size tokens: thumbnail, small, medium large...
		define('AVIR_RNW_IR_CL_WP_SIZE',		'size-');			// WordPress size prefix for thumbnail, small, medium large, full
		define('AVIR_RNW_IR_CL_IMG_SPC',		'pc-');				// Custom container size prefix
		define('AVIR_RNW_IR_CL_SIZESTR',	
			array('size-thumbnail'=>'thumbnail','size-small'=>'small','size-medium'=>'medium','size-large'=>'large','size-full'=>'full')
		);		
		// Default size percentage classes on insertion for horizontal images
		define('AVIR_RNW_IR_CL_DEFAINS',	
			array('thumbnail'=>NULL,'small'=>NULL,'medium'=>'pc-40','large'=>'pc-60','full'=>'pc-100')
		);		
		// Default size percentage classes on insertion for vertical images
		define('AVIR_RNW_IR_CL_DEFAINV',	
			array('thumbnail'=>NULL,'small'=>NULL,'medium'=>'pc-30','large'=>'pc-50','full'=>'pc-100')
		);		
		define('AVIR_RNW_IR_SH_CLEARFLO',		'avir_rnw_clear_float');		// shortcode to clear floats
		
		define('AVIR_RNW_MAX_IMG_X_SIZE', 		10000);	// Max image px width that can be processed
		define('AVIR_RNW_MAX_IMG_Y_SIZE', 		10000);	// Max image px height that can be processed
		define('AVIR_RNW_MAX_WTM_X_SIZE', 		1500);	// Max generated watermark px width
		define('AVIR_RNW_MAX_WTM_Y_SIZE', 		1500);	// Max generated watermark px height
		define('AVIR_RNW_MEMORY_LIMIT', 		1024);
		define('AVIR_RNW_TIME_LIMIT', 			60);
		
		// This replaces selected size by [Add Media] function in Classic Editor with a larger version for dynamic & lightbox images
		// The size attributes will be as selected by user for Editor Preview only and will be replaced on page output
		define('AVIR_RNW_AVG_DYNAMIC_IS', 		1000);	// For dynamically resized images, find a size closest to this and insert into post
		define('AVIR_RNW_AVG_DYNAMIC_TL', 		150);	// +-150 size range (to deviate from 1000) for dynamic image selection.
		define('AVIR_RNW_AVG_DYNAMIC_AL', 		array(700,1500));	// If not match found, catch any image with min 700 & max 1500 px width
		
	}
}
################################################
# DEFINE VARIABLE VALIDATION TOKENS
################################################
// 	foreach (avir_rnw_options_validation_tokens($var=NULL) as $a=>$b) ${$a}=$b; unset($a,$b);
function avir_rnw_options_validation_tokens($var=NULL) {
	$return=array( 
		// Add to 071223124916 and 081623011346
		'db_save'=>'_save_db',
		'min_num'=>'_min_num',	'max_num'=>'_max_num',
		'min_len'=>'_min_len',	'max_len'=>'_max_len',
		'min_ids'=>'_min_ids',	'max_ids'=>'_max_ids',	'mmi_sep'=>'_mmi_sep',
		'list'=>'_list',		'chbx'=>'_chbox',
	 );
	return $return;
}

################################################
# DEFINE DEFAULT SETTINGS AND ACCEPTED RANGES
################################################
/*	mode: 
	0-get defaults array
	1-reset all options to defaults, 2-auto set all options to default on first plugin use, 3-delete all options and temp imgs from DB
	4-get all default db settings only, 5-get all db stored settings
	10-uninstall var deletion only
*/
function avir_rnw_text_defaults() {
    return array('mode'=>'image','text'=>'','font'=>'sans','style'=>'regular','size'=>5,'color'=>'#ffffff');
}

function avir_rnw_settings_defaults($mode=0) {
	
	foreach (avir_rnw_options_validation_tokens($var=NULL) as $a=>$b) ${$a}=$b; unset($a,$b);

	$first_defaults_reset=0; $status_text='';
	if (($msz=AVIR_RNW_MAX_IMG_X_SIZE)<AVIR_RNW_MAX_IMG_Y_SIZE) $msz=AVIR_RNW_MAX_IMG_Y_SIZE;
	
	$exwm_i=NULL; $exwm_t=NULL; $fp=array(); $fp['path']=NULL; $fp['url']=NULL; $rem_dir=NULL; 
	$fp=in_array($mode,array(4,5),true) ? array('path'=>'','url'=>'') : avir_rnw_watermark_upload_dir(array());
	$fp=array_merge(array('path'=>'','url'=>''),$fp);
	$exwm_i='/'.AVIR_RNW_WATERM_FILE_TMPS;
	$exwm_t='image/png';

	$defaults=array(
		# RECIZE							DEF		Allowed value													Save to DB
		$v='avir_resize_enable'=>			0,		($v.$chbx)=>	'1',											($v.$db_save)=>1,
		$v='avir_resize_max_width'=>		1000, 	($v.$min_num)=>	100, 	($v.$max_num)=>AVIR_RNW_MAX_IMG_X_SIZE,		($v.$db_save)=>1,
		$v='avir_resize_max_height'=>		1000, 	($v.$min_num)=>	100, 	($v.$max_num)=>AVIR_RNW_MAX_IMG_Y_SIZE,		($v.$db_save)=>1,
		
		# WATERMARK
        'avir_rnw_text_watermark'=>avir_rnw_text_defaults(),
		$v='avir_watermark_enable'=>		0,		($v.$chbx)=>	'1',											($v.$db_save)=>1,
		$v='avir_watermark_file'=>			array('file'=>$fp['path'].$exwm_i,'url'=>$fp['url'].$exwm_i,'type'=>$exwm_t),
																													($v.$db_save)=>1,
		$v='avir_watermark_position'=>		'BR',	($v.$list)=>	'TL,TR,CN,BL,BR',								($v.$db_save)=>1,
		$v='avir_watermark_percentage'=>	20,		($v.$min_num)=>	5, 		($v.$max_num)=>100,						($v.$db_save)=>1,
		$v='avir_watermark_margin'=>		1,		($v.$min_num)=>	0, 		($v.$max_num)=>10,						($v.$db_save)=>1,
		$v='avir_watermark_transparency'=>	90,		($v.$min_num)=>	5, 		($v.$max_num)=>100,						($v.$db_save)=>1,
		$v='avir_watermark_upscale'=>		1,		($v.$chbx)=>	'1',											($v.$db_save)=>1,
		
		# META TAGS
		$v='avir_normalize_image_filenames'=>0, ($v.$chbx)=>'1', ($v.$db_save)=>1,
        $v='avir_rnw_filename_keep_case'=>0, ($v.$chbx)=>'1', ($v.$db_save)=>1,
		        $v='avir_title_from_filename'=>0, ($v.$chbx)=>'1', ($v.$db_save)=>1,
        $v='avir_metadata_case'=>'preserve', ($v.$list)=>'preserve,title,lower', ($v.$db_save)=>1,
        $v='avir_metadata_strip_video_suffix'=>0, ($v.$chbx)=>'1', ($v.$db_save)=>1,
        $v='avir_alt_exact_affixes'=>0, ($v.$chbx)=>'1', ($v.$db_save)=>1,
        $v='avir_rnw_editor_tools'=>0, ($v.$chbx)=>'1', ($v.$db_save)=>1,
        $v='avir_alt_from_filename'=>		0,		($v.$chbx)=>	'1',											($v.$db_save)=>1,
		$v='avir_alt_attr_prefix'=>			'',		($v.$min_len)=>	0, 		($v.$max_len)=>25,						($v.$db_save)=>1,
		$v='avir_alt_attr_suffix'=>			'',		($v.$min_len)=>	0, 		($v.$max_len)=>25,						($v.$db_save)=>1,
		
		# IMAGE PROCESSING
		$v='avir_rnw_keep_originals'=>0, ($v.$chbx)=>'1', ($v.$db_save)=>1,
        $v='avir_proc_img_quality'=>		80, 	($v.$min_num)=>	10, 	($v.$max_num)=>100,						($v.$db_save)=>1,
		$v='avir_proc_rsz_ignore_str'=>		'',		($v.$min_len)=>	0, 		($v.$max_len)=>80,						($v.$db_save)=>1,
		$v='avir_proc_wtm_ignore_str'=>		'',		($v.$min_len)=>	0, 		($v.$max_len)=>80,						($v.$db_save)=>1,
		$v='avir_remove_ign_str_alt'=>		0,		($v.$chbx)=>	'1',											($v.$db_save)=>1,
		$v='avir_proc_min_size'=>			50, 	($v.$min_num)=>	50, 	($v.$max_num)=>$msz-50,					($v.$db_save)=>1,
		$v='avir_proc_max_size'=>			$msz, 	($v.$min_num)=>	60, 	($v.$max_num)=>$msz,					($v.$db_save)=>1,
		$v='avir_proc_sizes_to_proccess'=>	'all',	($v.$min_len)=>	3, 		($v.$max_len)=>200,						($v.$db_save)=>1,	
		$v='avir_proc_interlace_enable'=>	0,		($v.$chbx)=>	'1', 											($v.$db_save)=>1, 
		$v='avir_proc_batch_img_numbers'=>	'',		($v.$min_ids)=>	0, 		($v.$max_ids)=>20,	($v.$mmi_sep)=>',', ($v.$db_save)=>0, 
		
		# FEATURES
		$v='avir_features_enable'=>			1,		($v.$chbx)=>	'1',											($v.$db_save)=>1,
		$v='avir_features_show_media_ids'=>	1,		($v.$chbx)=>	'1',											($v.$db_save)=>1,
		$v='avir_features_image_lightbox'=>	0,		($v.$chbx)=>	'1',											($v.$db_save)=>1,
		$v='avir_features_image_lb_classes'=>'wp-image-, your-style-class-here',		
													($v.$min_len)=>	0, 		($v.$max_len)=>80,						($v.$db_save)=>1,
		$v='avir_features_dyn_image_sizes'=>0,		($v.$chbx)=>	'1',											($v.$db_save)=>1,
		$v='avir_features_dis_right_click'=>0,		($v.$chbx)=>	'1',											($v.$db_save)=>1,
		
		# TWEAKS
		$v='avir_tweaks_content_clearance'=>0, ($v.$chbx)=>'1', ($v.$db_save)=>1,
		$v='avir_tweaks_enable'=>			0,		($v.$chbx)=>	'1',											($v.$db_save)=>1,
		$v='avir_tweaks_clear_float_tags'=>	'',		($v.$min_len)=>	0, 		($v.$max_len)=>25,						($v.$db_save)=>1,
		$v='avir_tweaks_pad_numbul_lists'=>	0,		($v.$chbx)=>	'1',											($v.$db_save)=>1,
		$v='avir_tweaks_rem_post_captns'=>	0,		($v.$chbx)=>	'1',											($v.$db_save)=>1,
		$v='avir_tweaks_rem_edit_captns'=>	0,		($v.$chbx)=>	'1',											($v.$db_save)=>1,
	);
	
	$updated_deleted=array();
	if ($mode) {
		$update_del=0;
		$check=get_option('avir_watermark_percentage');
		if ($mode==1) {
			$status_text=AVIR_RNW_A_ALL_OPTIONS_RESET;
			$update_del=1;
		} elseif ($mode===2 and empty($check)) {
			$update_del=1; 
			$first_defaults_reset=1;
			$status_text=AVIR_RNW_A_OPTIONS_FIRST_TMS;
		} elseif ($mode===3) {
			$status_text=AVIR_RNW_A_OPTIONS_DELET_TMS;
			$update_del=2;
			$r=get_option('avir_watermark_file');
			if (isset($r['file']) and $file=$r['file']) {
				$updated_deleted['file_deleted']=$file;
				avir_rnw_generate_watermark_files($file,0,'delete');
			}
		} elseif ($mode===4 or $mode===5) {
			$array=array();
			foreach ($defaults as $k=>$v) {
				if (!avir_rnw_str_ends_with($k,array($db_save,$list,$min_num,$max_num,$min_len,$max_len,$min_ids,$max_ids,$mmi_sep,$chbx))) {
					if ($mode===4) $array[$k]=$v;
					if ($mode===5) $array[$k]=get_option($k);
				}
			}
			$defaults=$array;
		} elseif ($mode===10) {
			$status_text=AVIR_RNW_A_OPTIONS_DELET_UNI;
			$update_del=2;
		}
		
		if ($update_del) {
			foreach ($defaults as $k=>$v) {
				if ($update_del==1) { // 071223124916
					if (!avir_rnw_str_ends_with($k,
						array($db_save,$list,$min_num,$max_num,$min_len,$max_len,$min_ids,$max_ids,$mmi_sep,$chbx))) {
						if ($mode===2 && get_option($k,false)!==false) continue;
						$updated_deleted[$k]=$v;
						update_option($k,$v);

					}
				} elseif ($update_del==2) {
					$v=get_option($k);
					if ($v===false) {
						$updated_deleted[$k]='not deleted - did not exist';
					} else {
						$updated_deleted[$k]='<b>DELETED</b> - existed';
						delete_option($k);
					}
				}
			}
		}
	}
	if ($mode==10) {
		if ($status_text and $rem_dir) $status_text .=' Removed '.$rem_dir; 
		$defaults=array();
	}
	return array('first_defaults_reset'=>$first_defaults_reset,'status_text'=>$status_text,
				 'updated_deleted'=>$updated_deleted, 'defaults'=>$defaults);
}
################################################
# GET WATERMARK UPLOAD DIR
################################################
/*	
	$res=avir_rnw_get_option_logic('avir_features_dyn_image_sizes',1);
	echo '<pre>'.print_r($res,1).'</pre>'; exit;
*/
function avir_rnw_watermark_upload_dir($file_loc) {
	// WordPress supplies the directory array when this function is an upload_dir filter.
	// Calling wp_get_upload_dir() from that filter would invoke it again recursively.
	$upload = empty($file_loc) ? wp_get_upload_dir() : $file_loc;
	if (empty($upload['error']) && !empty($upload['basedir']) && !empty($upload['baseurl'])) {
		$file_loc['subdir']=	'images/watermark';
		$file_loc['error']=false;
		$file_loc['basedir']=	trailingslashit($upload['basedir']).AVIR_RNW_STORAGE_FOLDER.'/'.$file_loc['subdir'];
		$file_loc['baseurl']=	trailingslashit($upload['baseurl']).AVIR_RNW_STORAGE_FOLDER.'/'.$file_loc['subdir'];
		$file_loc['path']=		$file_loc['basedir'];
		$file_loc['url']=		$file_loc['baseurl'];
		// Copy the sample watermark file to uploads dir
		$wtp_source=AVIR_RNW_PLUGIN_DIR.$file_loc['subdir'].'/'.AVIR_RNW_WATERM_FILE_TMPS;
		$wtm_target=$file_loc['basedir'].'/';
		if (!is_dir($wtm_target) && !wp_mkdir_p($wtm_target)) return array_merge($file_loc,array('error'=>'Watermark directory unavailable.'));
		$root=realpath($upload['basedir']); $real=realpath($wtm_target);
		if (!$root || !$real || strpos($real,rtrim($root,DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR)!==0) return array_merge($file_loc,array('error'=>'Watermark directory unavailable.')); 
		$wtm_target .=AVIR_RNW_WATERM_FILE_TMPS;
		if (is_link($wtm_target)) return array_merge($file_loc,array('error'=>'Watermark file unavailable.'));
		if (file_exists($wtp_source) and !file_exists($wtm_target) and !copy($wtp_source,$wtm_target)) {
			avir_rnw_error(81423122125,error_get_last(),'filed to copy file FROM: '.$wtp_source.' TO: '.$wtm_target.'',0);
		}
	} else {
		return array_merge($file_loc,array('error'=>!empty($upload['error']) ? $upload['error'] : 'Watermark directory unavailable.')); 
	}

	return $file_loc;
}
################################################
# GET OPTION STATE BASED ON DEPENDANCIES
################################################
/*
	$res=avir_rnw_get_option_logic('avir_features_dyn_image_sizes',1);
	echo $res; exit;
*/
function avir_rnw_get_option_logic($option,$logic) {
	$output=NULL;
	if ($option==='avir_features_show_media_ids' && $logic==1) return get_option($option,1);
	if ($option and $logic==1) {
		$options_sets=array();
		$options_sets['avir_resize_enable']=array(
			'avir_resize_max_width','avir_resize_max_height',
			'avir_proc_rsz_ignore_str','avir_proc_sizes_to_proccess','avir_proc_min_size','avir_proc_max_size'
		);
		$options_sets['avir_watermark_enable']=array(
			'avir_watermark_file','avir_watermark_position','avir_watermark_percentage',
			'avir_watermark_margin','avir_watermark_transparency','avir_watermark_upscale','avir_proc_min_size','avir_proc_max_size',
			'avir_proc_wtm_ignore_str','avir_proc_sizes_to_proccess'
		);
		$options_sets['avir_tweaks_enable']=array(
			'avir_tweaks_clear_float_tags','avir_tweaks_pad_numbul_lists','avir_tweaks_rem_post_captns','avir_tweaks_rem_edit_captns'
		);
		$options_sets['avir_features_enable']=array(
			'avir_features_show_media_ids','avir_features_image_lightbox','avir_features_image_lb_classes',
			'avir_features_dyn_image_sizes','avir_features_dis_right_click',
		);
		$options_sets['avir_alt_from_filename']=array(
			'avir_remove_ign_str_alt','avir_alt_attr_prefix','avir_alt_attr_suffix',
		);
		$key_state=NULL;
		foreach ($options_sets as $opt_key=>$opt_set) {
			$key_state=get_option($opt_key);
			foreach ($opt_set as $opt) {
				$opt_state=get_option($opt);
				if ($opt==$option and $key_state and $opt_state) {
					$output=$opt_state;
					break;
				}
			}
			if ($output) break;
		}
	}
	return $output;
}
################################################
# DISABLE CONTENT SPELL AND AUTO CORRECT FOR TEXT INPUTS
################################################
function avir_rnw_disable_content_checks($var=0) {
	$v='autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false"';
	return ' '.$v;
}

?>