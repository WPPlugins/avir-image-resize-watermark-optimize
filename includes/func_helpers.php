<?php
if (!defined('ABSPATH')) exit('EX06142370045');

#======================================================= WP VAR DEFINITIONS ======================================================#

################################################
# ERROR FN
################################################
/*
	$var=1; $var[]=2; // Test err
	$res=avir_rnw_error('E-16510',array('func vars'),'lang function failure'); 
	echo $res;
	exit;
	
	avir_rnw_error(8142315627,error_get_lastPlus(),'__',0);
*/
function avir_rnw_error($error_num,$data=NULL,$desc=NULL,$reset=0,$errFile='_avir_err_log') {
    $message='AVIR image processing error: '.preg_replace('/[^0-9A-Za-z-]/','',(string)$error_num);
    // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Opt-in WordPress debug logging, containing only a fixed diagnostic code.
    if (defined('WP_DEBUG') && WP_DEBUG && defined('WP_DEBUG_LOG') && WP_DEBUG_LOG) error_log($message);
    return $message;
}


################################################
# PRELOAD SCRIPTS AND CSS
################################################
function avir_rnw_admin_preload($hook) {
    if (!in_array($hook,array('toplevel_page_'.AVIR_RNW_ADMIN_PGT_SETTINGS,'settings_page_'.AVIR_RNW_ADMIN_PGT_SETTINGS),true)) return;
	$v=AVIR_RNW_FILEPATH_JSSM_ADM;
    wp_register_script('avir_img_opt_js',	AVIR_RNW_PLUGIN_URL.$v,array('jquery'),filemtime(AVIR_RNW_PLUGIN_DIR.$v),false);
    wp_enqueue_script('avir_img_opt_js');
    wp_enqueue_style('avir-rnw-release-admin',AVIR_RNW_PLUGIN_URL.'css/release-admin.css',array(),AVIR_RNW_PLG_VERSION);
    wp_enqueue_script('avir-rnw-text-watermark',AVIR_RNW_PLUGIN_URL.'js/text-watermark.js',array('avir_img_opt_js'),AVIR_RNW_PLG_VERSION,true);
	$v=AVIR_RNW_FILEPATH_CSSM_ADM;
    wp_register_style('avir_img_opt_css',	AVIR_RNW_PLUGIN_URL.$v,NULL,filemtime(AVIR_RNW_PLUGIN_DIR.$v));
    wp_enqueue_style('avir_img_opt_css');
}
################################################
# PRELOAD FRONT-END CSS & JS
################################################
function avir_rnw_layout_css($css, $dynamic, $lightbox, $lists, $headers) {
    // Only switch existing marker selectors. Keep declarations, order and breakpoints unchanged.
    if (!$dynamic) $css=str_replace('AvirCM,.avir-cust-pc-', 'AvirCM,.avir-cust-pc_disbl_tag-', $css);
    if (!$lightbox) $css=str_replace('AvirCM,.avir-imlbox-', 'AvirCM,.avir-imlbox_disbl_tag-', $css);
    if ($lists) {
        foreach (array('.entry-content ol','.content ol','.entry-content ul','.content ul') as $selector) {
            $css=str_replace('AvirCM,'.$selector.'_disbl_tag','AvirCM,'.$selector,$css);
        }
    }
    foreach (array('h1','h2','h3','h4') as $tag) {
        if (in_array($tag,$headers,true)) $css=str_replace('AvirCM,'.$tag.'_disbl_tag','AvirCM,'.$tag,$css);
    }
    return $css;
}
function avir_rnw_current_layout_css() {
    $css=file_get_contents(AVIR_RNW_PLUGIN_DIR.AVIR_RNW_FILEPATH_CSSM_FRR);
    if (!is_string($css)) return '';
    $headers=avir_rnw_get_option_logic('avir_tweaks_clear_float_tags',1);
    $headers=$headers ? avir_rnw_list_to_array($headers) : array();
    return avir_rnw_layout_css($css, avir_rnw_get_option_logic('avir_features_dyn_image_sizes',1), avir_rnw_get_option_logic('avir_features_image_lightbox',1), avir_rnw_get_option_logic('avir_tweaks_pad_numbul_lists',1), $headers);
}
/** Publish a validated local temporary file without a non-atomic copy fallback. */
function avir_rnw_atomic_replace($source,$destination) {
    if (!is_file($source) || is_link($source) || is_link($destination)) return false;
    $src=stat($source); $dst=stat(dirname($destination));
    if (!$src || !$dst || $src['dev']!==$dst['dev']) return false;
    // Same filesystem only: avoid PHP's cross-filesystem non-atomic copy fallback.
    // phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename -- Atomic publication without copying over a valid image.
    return rename($source,$destination);
}
/** Private staging for original or processed media. Do not put temporary image copies in public uploads. */
function avir_rnw_processing_temp($destination=null) {
     $target=$destination===null?null:realpath(dirname($destination));
    $wp=realpath(ABSPATH); $uploads=wp_get_upload_dir(); $upload_root=empty($uploads['basedir'])?false:realpath($uploads['basedir']);
    // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Server path is used only for realpath containment checks, never for writing.
    $doc=isset($_SERVER['DOCUMENT_ROOT']) && is_string($_SERVER['DOCUMENT_ROOT']) && $_SERVER['DOCUMENT_ROOT']!=='' ? realpath(wp_unslash($_SERVER['DOCUMENT_ROOT'])) : false;
    if (!$wp || !$upload_root || ($destination!==null && !$target)) return false;
    $dirs=defined('WP_TEMP_DIR')?array(WP_TEMP_DIR,sys_get_temp_dir()):array(sys_get_temp_dir());
    $root=false;
    foreach ($dirs as $dir) {
        $candidate=realpath($dir);
        if (!$candidate || !is_writable($candidate)) continue;
        foreach (array($wp,$upload_root,$doc) as $public) if ($public && ($candidate===$public || strpos($candidate,rtrim($public,DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR)===0)) continue 2;
        if ($target!==null) {
            $a=stat($candidate); $b=stat($target);
            if (!$a || !$b || $a['dev']!==$b['dev']) continue;
        }
        $root=$candidate; break;
    }
    if (!$root) return false;
    $tmp=tempnam($root,'avir-rnw-');
    if (!$tmp || dirname($tmp)!==$root || is_link($tmp)) { if ($tmp && is_file($tmp)) wp_delete_file($tmp); return false; }
    if (!avir_rnw_local_permissions($tmp,0600)) { wp_delete_file($tmp); return false; }
    return $tmp;
}
function avir_rnw_local_permissions($path,$permissions) {
    if (!is_file($path) || is_link($path)) return false;
    // The file was created by the current PHP process; no remote filesystem transport is appropriate.
    // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_chmod -- Preserve original media permissions on a local staging file before atomic publication.
    return chmod($path,$permissions);
}
function avir_rnw_layout_url() {
    $css=avir_rnw_current_layout_css();
    $upload=wp_get_upload_dir();
    if (!$css || !empty($upload['error']) || empty($upload['basedir'])) return false;
    $dir=trailingslashit($upload['basedir']).AVIR_RNW_STORAGE_FOLDER.'/layout';
    if (!is_dir($dir) && !wp_mkdir_p($dir)) return false;
    $root=realpath($upload['basedir']); $actual=realpath($dir);
    if (!$root || !$actual || strpos($actual,rtrim($root,DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR)!==0) return false;
    $name='layout-'.hash('sha256',$css).'.css';
    $file=$dir.'/'.$name;
    if (is_link($file)) return false;
    if (!is_file($file) || hash_file('sha256',$file)!==hash('sha256',$css)) {
        $temp=tempnam($dir,'avir-');
        if (!$temp) return false;
        $ok=file_put_contents($temp,$css,LOCK_EX)===strlen($css);
        if ($ok) avir_rnw_local_permissions($temp,0644);
        if (!$ok || !avir_rnw_atomic_replace($temp,$file)) { if (is_file($temp)) wp_delete_file($temp); return false; }
    }
    return trailingslashit($upload['baseurl']).AVIR_RNW_STORAGE_FOLDER.'/layout/'.$name;
}
function avir_rnw_frontend_preload($attr,$content=NULL) {
	$op1=avir_rnw_get_option_logic('avir_features_image_lightbox',1);
	if ($op1) {
		$v=AVIR_RNW_FILEPATH_JSSM_FRT;
		wp_register_script('avir-scripts',	AVIR_RNW_PLUGIN_URL.$v,array('jquery'),filemtime(AVIR_RNW_PLUGIN_DIR.$v),false);
		wp_enqueue_script('avir-scripts');
	}
	$op2=avir_rnw_get_option_logic('avir_features_dyn_image_sizes',1);
	$op3=avir_rnw_get_option_logic('avir_tweaks_pad_numbul_lists',1);
	$op4=avir_rnw_get_option_logic('avir_tweaks_clear_float_tags',1);
	if ($op1 or $op2 or $op3 or $op4) {
		$url=avir_rnw_layout_url();
		if ($url) wp_enqueue_style('avir-styles',$url,array(),AVIR_RNW_PLG_VERSION,'all');
		else {
			wp_register_style('avir-styles',false,array(),AVIR_RNW_PLG_VERSION);
			wp_enqueue_style('avir-styles');
			wp_add_inline_style('avir-styles',avir_rnw_current_layout_css());
		}
	}
}
################################################
# PRELOAD FRONT-END CSS FEATURE MODS
################################################
function avir_rnw_frontend_dynamic_elements(){
	$script='';
	$v=intval(avir_rnw_get_option_logic('avir_features_dis_right_click',1));
	if ($v) {
		$script .='document.oncontextmenu=function(){return false;};document.onselectstart=function(){return false;};';
	}
	$v=intval(avir_rnw_get_option_logic('avir_features_image_lightbox',1));
	if ($v) {
		$v=''; // $v='[class*="wp-image-"]'; // , [class*="custom-image-"]
		$lbo=avir_rnw_get_option_logic('avir_features_image_lb_classes',1);
		if ($lbo) {
			$lbo_arr=avir_rnw_list_to_array($lbo,$delimeter=',',$remove_dups=1,$trim=1,$drop_whitespace=0);
			if (is_array($lbo_arr) and array_filter($lbo_arr)) {
				foreach ($lbo_arr as $lb_class) {
					if ($lb_class) $v .=',[class*="'.$lb_class.'"]';
				}
			}
			$script .="document.addEventListener('DOMContentLoaded', function() { avir_image_lightbox(".wp_json_encode(trim($v,','), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)."); });";
		}
	}
    if ($script) {
        wp_register_script('avir-rnw-dynamic',false,wp_script_is('avir-scripts','enqueued') ? array('avir-scripts') : array(),AVIR_RNW_PLG_VERSION,false);
        wp_enqueue_script('avir-rnw-dynamic');
        wp_add_inline_script('avir-rnw-dynamic',$script);
    }
}
################################################
# CURRENT ADMIN URL
################################################
function avir_rnw_request_method() {
    return isset($_SERVER['REQUEST_METHOD']) && is_string($_SERVER['REQUEST_METHOD']) ? strtoupper(sanitize_key(wp_unslash($_SERVER['REQUEST_METHOD']))) : '';
}
function avir_rnw_current_admin_url() {
	$uri=isset($_SERVER['REQUEST_URI']) ? esc_url_raw(wp_unslash($_SERVER['REQUEST_URI'])):'';
	$uri=preg_replace( '|^.*/wp-admin/|i','',$uri);
	if (!$uri) return '';
	$v=remove_query_arg( array('_wpnonce','_wc_notice_nonce','wc_db_update','wc_db_update_nonce','wc-hide-notice'),admin_url($uri));
	return $v;
}		
################################################
# APP SHORTCUTS
################################################
// Add app settings link to WP main menu
function avir_rnw_add_menu_item() {
    add_menu_page(
		__('AVIR Image Tools', 'avir-image-resize-watermark-optimize'),
		__('AVIR Image Tools', 'avir-image-resize-watermark-optimize'),
		'manage_options',
		AVIR_RNW_ADMIN_PGT_SETTINGS,
		'avir_rnw_size_wtm_page_options',
		AVIR_RNW_PLUGIN_URLIMAGES.'ui/avir-rnw-logo-20x20.png' 
	);
	add_submenu_page(AVIR_RNW_ADMIN_PGT_SETTINGS, __('AVIR image tools','avir-image-resize-watermark-optimize'), __('AVIR image tools','avir-image-resize-watermark-optimize'), 'manage_options', AVIR_RNW_ADMIN_PGT_SETTINGS.'-media', 'avir_rnw_media_page');
    remove_submenu_page(AVIR_RNW_ADMIN_PGT_SETTINGS, AVIR_RNW_ADMIN_PGT_SETTINGS.'-media');
	add_submenu_page(AVIR_RNW_ADMIN_PGT_SETTINGS, __('Configuration Backup & Transfer','avir-image-resize-watermark-optimize'), __('Backup & Transfer','avir-image-resize-watermark-optimize'), 'manage_options', AVIR_RNW_ADMIN_PGT_SETTINGS.'-transfer', 'avir_rnw_config_page');
	$guide_hook = add_submenu_page(AVIR_RNW_ADMIN_PGT_SETTINGS, __('Setup & User Guide','avir-image-resize-watermark-optimize'), __('Setup & User Guide','avir-image-resize-watermark-optimize'), 'manage_options', AVIR_RNW_ADMIN_PGT_SETTINGS.'-guide', 'avir_rnw_render_guide');
    if ($guide_hook) {
        add_action('admin_enqueue_scripts', function($hook) use ($guide_hook) {
            if ($hook === $guide_hook) wp_enqueue_style('avir-rnw-guide', AVIR_RNW_PLUGIN_URL.'css/guide.css', array(), AVIR_RNW_PLG_VERSION);
        });
    }
}
// Add plugin settings link to WP settings menu
function avir_rnw_add_settings_menu_item() {
	add_options_page(AVIR_RNW_PLUGIN_TITLE.' '.avir_rnw_ucfirst(AVIR_RNW_W_SETTINGS),AVIR_RNW_PLUGIN_MENU_NAME,'manage_options',AVIR_RNW_ADMIN_PGT_SETTINGS,'avir_rnw_size_wtm_page_options');
}
// Add plugin settings link beforre activate/deactivate link
function avir_rnw_plugin_action_links($links) {
	if (is_multisite() and!is_main_site () and !current_user_can ('manage_network_plugins')) {
		return $links;
	}
	array_unshift($links, 
		'<a href="'.AVIR_RNW_PLUGIN_SETTINGS_URL.'">'.avir_rnw_ucfirst(AVIR_RNW_W_SETTINGS).'</a>' );
	return $links;
}


#======================================================= DATA RESPONSE PARSING ======================================================#

################################################
# PARSE POSITION LANG
################################################
function avir_rnw_lang_parse_pos_setting($db_var) {
	$v='';
	if ($db_var=='TL') 		$v=AVIR_RNW_WP_OPT_POS_TOPLFT;
	elseif ($db_var=='TR') 	$v=AVIR_RNW_WP_OPT_POS_TOPRGH;
	elseif ($db_var=='CN') 	$v=AVIR_RNW_WP_OPT_POS_CENTER;
	elseif ($db_var=='BR') 	$v=AVIR_RNW_WP_OPT_POS_BOT_LFT;
	elseif ($db_var=='TL') 	$v=AVIR_RNW_WP_OPT_POS_BOT_RGH;
	return $v;
}
################################################
# PARSE PERCENTAGE VALUE LANG
################################################
function avir_rnw_lang_parse_percentage($db_var) {
	if ($db_var<>'') return $db_var.'%';
}
################################################
# PARSE CHECKBOX LANG
################################################
function avir_rnw_lang_parse_checkbox($db_var) {
	if ($db_var) 		return AVIR_RNW_WP_OPT_ENABLED;
	elseif (!$db_var) 	return AVIR_RNW_WP_OPT_DISABLED;
}
################################################
# CHECK IF BLOCK EDITOR IS ACTIVE
################################################
function avir_rnw_is_gutenberg_active() {
    $gutenberg = ! ( false === has_filter( 'replace_editor', 'gutenberg_init' ) ); // Gutenberg plugin is installed and activated.
    $block_editor = version_compare( $GLOBALS['wp_version'], '5.0-beta', '>' ); // Block editor since 5.0.
    if (!$gutenberg and !$block_editor) return false;
    if (avir_rnw_is_classic_editor_plugin_active()) {
        $editor_option=get_option('classic-editor-replace');
        $block_editor_active=array('no-replace','block');
        return in_array( $editor_option,$block_editor_active,true);
    }
    return true;
}
function avir_rnw_is_classic_editor_plugin_active() {
    if (!function_exists('is_plugin_active')) include_once ABSPATH . 'wp-admin/includes/plugin.php';
    if (is_plugin_active('classic-editor/classic-editor.php')) return true;
    return false;
}
################################################
# PARSE CHECKBOX LANG
################################################
function avir_rnw_alert_stored_img_size_token($warning_text) {
	$tokens_not_present='';
	if ($warning_text and $r=avir_rnw_get_option_logic('avir_proc_sizes_to_proccess',1)) {
		$sizes=avir_rnw_list_to_array($r);
		if (is_array($sizes) and array_filter($sizes)) {
			$avail_tokens=avir_rnw_get_all_wp_image_size_tags(array('mode'=>1));
			$avail_tokens[]='all';
			$array=array();
			foreach ($sizes as $token) {
				if (!in_array($token,$avail_tokens)) {
					$array[]=$token;
				}
			}
			if (array_filter($array)) {
				$tokens_not_present='<div class="avir-check-alert-attn">'.str_replace('%TOKENLIST%',implode(', ',$array),$warning_text).'</div>';
			}
		}
	}
	return $tokens_not_present;
}


#======================================================= IMAGE PROCESSING ======================================================#

################################################
# PROPORTIONAL RESIZE
################################################
/*	
	// Calculate the size of an image to fit within specified width/height
	$r=avir_rnw_proportional_image_resize($orig_width=267,$orig_height=400,$max_width=300,$max_height=300,$upscale=0);
	echo '<pre>'.print_r($r,1).'</pre>'; exit; 
	
	// Calculate the size of watermark based on watermark size percentage in relaction to original image size
	$wtm_perc_size=	50;	// Watermark percentage size
	$wtm_width=		300;  	$wtm_height=	50;		// Watermark image size
	$img_x_size=	1000; 	$img_y_size=	1000;	// Target image
	
	$wtm_max_width=($img_x_size*$wtm_perc_size)/100;
	$wtm_max_height=($img_y_size*$wtm_perc_size)/100;
	$r=avir_rnw_proportional_image_resize($wtm_width,$wtm_height,$wtm_max_width,$wtm_max_height,$wtm_upscale=1);
	echo '<pre>'.print_r($r,1).'</pre>'; exit; 
*/
function avir_rnw_proportional_image_resize($orig_width,$orig_height,$max_width,$max_height,$upscale=0) {
	$w=(int)$orig_width; $h=(int)$orig_height;
	if ($orig_width and $orig_height and $max_width and $max_height) {
		if ($orig_width>$max_width or $orig_height>$max_height or $upscale==1) {
			$wR=$max_width/$orig_width;
			$hR=$max_height/$orig_height;
			$ratio=min($wR,$hR);
			$w=(int)round($orig_width*$ratio);
			$h=(int)round($orig_height*$ratio);	
		}
	}
	return array($w,$h);
}






#================================================== WP EDITOR INSERTS MODIFICATIONS =================================================#

################################################
# IMAGE: MODIFY IMAGE INSERTION CODE IN EDITOR
################################################
/*
	Converts WITH CAPTION original image insertion
	from 	[caption id="attachment_1095" align="alignleft" width="1024"]
			<img src="https..." alt="alt text" width="1024" height="683" class="size-large wp-image-1095" />
	
	to 		[caption id="attachment_1095" align="alignleft" width="1024" class="avir-cust-pc-50"]
			<img src="https..." alt="alt text" width="1024" height="683" class="wp-image-1095 size-large avir-cust" />
			
	Converts WITH NO CAPTION original image insertion
	from 	<img src="https..." alt="alt text" width="688" height="1024" class="alignleft size-large wp-image-1096" />
	to		<img src="https..." alt="alt text" width="688" height="1024" class="wp-image-1096 alignleft size-large avir-cust-pc-50" />
*/
function avir_rnw_html_modify_image_insertion_in_editor($html,$id,$caption,$title,$align,$url_link,$size,$alt){  
	if ($id>0 and avir_rnw_get_option_logic('avir_features_dyn_image_sizes',1)){
		if (avir_rnw_get_option_logic('avir_tweaks_rem_edit_captns',1)) $caption='';
		/*	$post=get_post($id);
		$media_data=array(
			$post->ID, // media id[0]
			$post->post_content, // media description
			$post->post_excerpt // media caption
		);*/
		if ($v=AVIR_RNW_IR_CL_DEFAULT) $mod_class=$v; else $mod_class='';
		$img_size=array();
		if ($size) {
			$img_size=wp_get_attachment_image_src($id,$size); 
		}
		if (isset($img_size[0])) $img_srs=		$img_size[0]; 	else $img_srs='';
		if (isset($img_size[1])) $img_width=	$img_size[1]; 	else $img_width='';
		if (isset($img_size[2])) $img_height=	$img_size[2]; 	else $img_height='';

		// Override image srs to a larger version for dynamic images to scale up and resize
		if ($size<>'full' and $size<>'thumbnail' and $img_srs and $v1=AVIR_RNW_AVG_DYNAMIC_IS and $v2=AVIR_RNW_AVG_DYNAMIC_TL) {
			$res=avir_rnw_get_image_sizes_by_id(array('image_id'=>$id,'target_size'=>array('target'=>$v1,'range'=>$v2)),'selected_image');
			if (isset($res['url']) and $v=$res['url'] and avir_rnw_is_supported_image_type($v)) {
				$img_srs=$v;
			}
		}
		$new_html=''; $img_class='';

		if ($html and $id and $size) {
			
			// Set vertical images to smaller size
			$vertHor=AVIR_RNW_IR_CL_DEFAINS;
			if (($img_width*1.3)<$img_height) {
				$vertHor=AVIR_RNW_IR_CL_DEFAINV;
			}
			
			// Caption
			if ($v=$caption) {
									$new_html .=	'[caption';
				if ($v=$id) 		$new_html .=	' id="attachment_'.absint($v).'"';
				if ($v=$align) 		$new_html .=	' align="'.esc_attr('align'.$v).'"';
				if ($v=$img_width) 	$new_html .=	' width="'.absint($v).'"';
				if ($v=$mod_class) 	{
					if (isset($vertHor[$size])) $sz='-'.$vertHor[$size]; else $sz='';
					$new_html .=	' class="'.esc_attr($v.$sz).'"';
				}
				if ($v=$caption) 	$new_html .=	']';
			}
			// Image							  
			if ($v=$url_link) 	$new_html .=	'<a href="'.esc_url($v).'">';
			if ($v=$img_srs)	$new_html .=	'<img src="'.esc_url($v).'"';
			if ($v=$alt) 		$new_html .=	' alt="'.esc_attr($v).'"';
			if ($v=$img_width) 	$new_html .=	' width="'.absint($v).'"';
			if ($v=$img_height) $new_html .=	' height="'.absint($v).'"';
			

								
			if ($v=$id) 		$img_class .=	' wp-image-'.$v;
			if (!$caption and $v=$align) 		$img_class .=' align'.$v;
			if ($v=$size) 		{
				$img_class .=	' '.AVIR_RNW_IR_CL_WP_SIZE.$v; // size-medium causes WP JS to force image size in some instances
			}
			if ($v=$mod_class) 	{
				if (!$caption and $size and isset($vertHor[$size])) $sz='-'.$vertHor[$size]; else $sz='';
				$img_class .=	' '.$v.$sz;
			}
			//if (!$caption and $v=$mod_class) 	$img_class .=AVIR_RNW_IR_CL_INACTIVE.$size;
			if ($v=$img_class) 	$new_html .=	' class="'.esc_attr(trim($img_class)).'"';
			if ($v=$img_srs)	$new_html .=	' />';
			if ($v=$url_link) 	$new_html .=	'</a>';
			if ($v=$caption) 	$new_html .=	wp_kses_post($caption).'[/caption]';
			if ($v=$new_html)	$html=$v;
		}
	}
	return $html;
}






#======================================================= WP OUTPUT MODIFICATION ======================================================#

################################################
# IMAGE: MODIFY NO CAPTION IMAGE ATTRIBUTES ON RENDER
################################################
function avir_rnw_modify_post_image_attributes_on_post_render($html) {
	
	if (avir_rnw_get_option_logic('avir_features_dyn_image_sizes',1) and $html and is_singular() and in_the_loop() and is_main_query()) {
		// Delete image sets and and associative sizes from rendered image tags
		$html=avir_rnw_delete_attribues_in_tag_if_tag_class_exists($html,$tag=array('img','<','>'),'class',AVIR_RNW_IR_CL_DEFAULT,['srcset','sizes'],0);
		// Delete static image size attributes from rendered image tags
		$html=avir_rnw_delete_attribues_in_tag_if_tag_class_exists(
			$html,$tag=array('img','<','>'),'class',AVIR_RNW_IR_CL_DEFAULT,['width','height'],0
		);
		// Replace WP size attribute with new size class if this is an image without captions
		$replacementMap=array();
		$replacementMap[AVIR_RNW_IR_CL_DEFAULT.'-']='';
		$replacementMap[AVIR_RNW_IR_CL_WP_SIZE]=AVIR_RNW_IR_CL_LIGHBOX.' '.AVIR_RNW_IR_CL_DEFAULT.AVIR_RNW_IR_CL_IMG_TAG.' ';
		$arr=avir_rnw_replace_multiple_attribute_vals_in_tag_if_value(
			$html,$tag=array('img','<','>'),$case=1,'class',AVIR_RNW_IR_CL_DEFAULT,$replacementMap
		);
		$html=$arr['html'];
	}
	return $html;
}
################################################
# CAPTIONS/IMAGE: MODIFY OR DISABLE CAPTIONS AND IMAGE PROPERTIES IN IMAGES USED WITH CAPTIONS
################################################
/*
	Converts WITH CAPTION original image insertion
	from 	[caption id="attachment_1095" align="alignleft" width="1024" class="avir-cust-pc-50"]
			<img src="https..." alt="alt text" width="1024" height="683" class="wp-image-1095 size-large avir-cust" />
	
	to 		<figure class="alignleft avir-cust-capc large pc-50">
			<img class="wp-image-1095 size-large mwl-img">
			
	Converts WITH NO CAPTION original image insertion
	from 	<img width="688" height="1024" class="wp-image-1096 alignleft size-large avir-cust-pc-50" />
	to		<img class="wp-image-1096 alignleft avir-cust-imgc large pc-50" >
*/
function avir_rnw_modify_post_image_attr_with_caps_on_post_render($deprecated,$attr,$html) {
	
	// This function is NOT called when post is created with Block Editor
	if ($html and is_singular() and in_the_loop() and is_main_query() ) {
		$trig_class=AVIR_RNW_IR_CL_DEFAULT;
		$cust_css_en=avir_rnw_get_option_logic('avir_features_dyn_image_sizes',1);
		$remove_captions=avir_rnw_get_option_logic('avir_tweaks_rem_post_captns',1);
		
		$id_fig=''; $id_cap=''; $aria_fig=''; $wp_cap_tcl='';
		$editor_class=''; $width=''; $align=''; $align_cap=''; $caption=''; $elem_class=''; 
		$no_caps_from_wr_plugin=0;
		if (isset($attr['id'])) {
			$id_fig=		' id="'.esc_attr($attr['id']).'"';
			$id_cap=		' id="'.esc_attr('caption-'.$attr['id']).'"';
			$aria_fig=		' aria-describedby="'.esc_attr('caption-'.$attr['id']).'"';
			$wp_cap_tcl=	' class="wp-caption-text"';
			if (isset($attr['class'])) 		$editor_class=	trim($attr['class']);
			if (isset($attr['width'])) 		$width=			' style="width: '.absint($attr['width']).'px"';
			if (isset($attr['align'])) 	{	
											$align=			trim($attr['align']); 
											$align_cap=		'wp-caption '.$attr['align'].''; 
											$elem_class=	' class="'.esc_attr($align).'"';
			}
			if (isset($attr['caption'])) 	$caption=		$attr['caption'];
		}
		
		if ($cust_css_en and $trig_class and $attr and is_array($attr) and isset($attr['caption']) and $html) {
			// Remove extra attributes supplied by WP from images that contain custom class string
			$html=avir_rnw_delete_attribues_in_tag_if_tag_class_exists(
				$html,$tag=array('img','<','>'),'class',AVIR_RNW_IR_CL_DEFAULT,['srcset','sizes','width','height'],0
			);

			// Get image size from WP generated image class (wp-image-138 size-full)
			$res=avir_rnw_read_attribute_from_tag_string($html,$tag=array('img','<','>'),'class',$case_sens=0);
			$img_size='';
			$img_size_str='';
			if ($res) {
				$res=preg_split('/\s+/u',trim($res));
				if (is_array($res) and array_filter($res)) {
					foreach ($res as $sz) {
						if (isset(AVIR_RNW_IR_CL_SIZESTR[$sz]) and $v=AVIR_RNW_IR_CL_SIZESTR[$sz]) {
							$img_size_str=$sz;
							$img_size=' '.str_replace(AVIR_RNW_IR_CL_WP_SIZE,'',$v);
							break;
						}
					}
				}
			}
			// Extract added avir pc-50 size string
			$size_suffix='';
			if (isset($attr['class']) and $editor_class) {
				if (isset($attr['align'])) {
					$size_suffix=trim(str_replace($trig_class,'',$editor_class)); // pc-30
					$editor_class=trim(str_replace($size_suffix,'',$editor_class));
				}
			}
			
			// Captions disabled
			if ($remove_captions and $img_size_str and $editor_class) {
				$numb=avir_rnw_extract_string_from_tag_attribute($html,$tag = array('img', '<', '>'),'class','wp-image-');
				if ($numb and is_numeric($numb) and $numb>1) $wp_image=trim('wp-image-'.$numb).' '; else $wp_image='';
				$new_image_class=trim($wp_image.$align.' '.$img_size_str.' '.$editor_class.'-'.trim($size_suffix,'-'));

				$html=avir_rnw_replace_full_attr_in_tag_if_attrib_val_exist(
					$html, $tag=array('img','<','>'),'class',AVIR_RNW_IR_CL_DEFAULT,$new_image_class
				);
				$no_caps_from_wr_plugin=1;
			
			// With captions
			} elseif ($editor_class and $size_suffix)  {
				$width='';
				$new_image_class=trim($editor_class.AVIR_RNW_IR_CL_CAP_CON.$img_size.' '.trim($size_suffix,'-'));
				if ($v=$new_image_class) $elem_class=' class="'.esc_attr($align.' '.$v).'"';
				
				// Append lightbox class - unused
				$html=avir_rnw_append_class_to_tag_if_class_exists_regex(
					$html,$tag=array('img','<','>'),'class',$classToCheck=AVIR_RNW_IR_CL_DEFAULT, $classToAdd=AVIR_RNW_IR_CL_LIGHBOX,$case=1
				);
				// Remove default trigger class
				$html=avir_rnw_remove_multiple_attribute_values_in_specified_tag($html,$tag=array('img','<','>'),$case_sens=1,
					['class','class'],['avir-cust-imgc',AVIR_RNW_IR_CL_DEFAULT]
				);
				// Append a new class set for caption text
				$wp_cap_tcl=' class="'.esc_attr('wp-caption-text '.$editor_class.AVIR_RNW_IR_CL_CAP_TXT).'"';
			
			// For image with caption inserted into post without RW plugin captioned image insertion
			} elseif ($caption and $v=$align) {
				$elem_class=' class="'.esc_attr('wp-caption '.$v).'"';
			}
			
			// Create captioned image block
			if ($html and $no_caps_from_wr_plugin==0 and $caption and $id_fig and $id_cap)  {
				$html='<figure'.$id_fig.$aria_fig.$width.$elem_class.'>'.$html.'<figcaption'.$id_cap.$wp_cap_tcl.'>'.wp_kses_post($caption).'</figcaption></figure>';
			}

		}
	}
	return $html;
};



#================================================= TAG AND ATTRIBUTES MANIPULATION ================================================#
################################################
# DELETE A TAG ATTRIBUTE WITHIN THE TAG IF AN ATTRIBUTE VALUE EXISTS
################################################
/*
	$html='<div class="test my-class test1" id="my-id">Content</div><div class="other-class">Some text</div>';
	$html=avir_rnw_delete_attribues_in_tag_if_tag_class_exists($html,$tag=array('img','<','>'),'class','avir-cust',['srcset', 'sizes'],0);
	echo(htmlentities($html)); exit; // ,$tag=array('img','<','>'),'class'
*/
/** Transform only actual attributes on matching HTML tags. Values are decoded and escaped on serialization. */
function avir_rnw_edit_tag_attributes($html,$name,$callback) {
    if (!is_string($html) || !preg_match('/\A[a-z][a-z0-9-]*\z/iD',$name)) return $html;
    if (class_exists('WP_HTML_Tag_Processor')) {
        $tags=new WP_HTML_Tag_Processor($html);
        while ($tags->next_tag(array('tag_name'=>strtoupper($name)))) {
            $read=function($attr) use ($tags) { return $tags->get_attribute($attr); };
            foreach ($callback($read) as $attr=>$value) {
                if ($value===null) $tags->remove_attribute($attr);
                else $tags->set_attribute($attr,$value);
            }
        }
        return $tags->get_updated_html();
    }
    // Older core: match whole well-formed tags and attributes, respecting paired quotes. Skip raw text and comments.
    $pattern='~<!--.*?(?:-->|$)|<(script|style|textarea|title|xmp|iframe|noembed|noframes|noscript)\b(?:"[^"]*"|\'[^\']*\'|[^\'">])*?>.*?(?:</\1\s*>|$)|</?[A-Za-z][A-Za-z0-9:_-]*\b(?:"[^"]*"|\'[^\']*\'|[^\'">])*?>~is';
    $result=preg_replace_callback($pattern,function($match) use ($name,$callback) {
        $tag=$match[0];
        if (!preg_match('~\A<'.preg_quote($name,'~').'(?=\s|/?>)~i',$tag,$head)) return $tag;
        $position=strlen($head[0]); $attrs=array();
        $pattern='~\G(\s+)([A-Za-z_:][A-Za-z0-9_.:-]*)(?:\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s"\'=<>`]+)))?~';
        while (preg_match($pattern,$tag,$m,PREG_OFFSET_CAPTURE,$position)) {
            $key=strtolower($m[2][0]); if (isset($attrs[$key])) return $tag;
            $value=true; foreach (array(3,4,5) as $i) if (isset($m[$i]) && $m[$i][1]>=0) { $value=html_entity_decode($m[$i][0],ENT_QUOTES|ENT_HTML5,'UTF-8'); break; }
            // With PHP 7.0, unmatched intermediate captures can be empty with offset -1.
            $attrs[$key]=array('offset'=>$position,'length'=>strlen($m[0][0]),'value'=>$value); $position+=strlen($m[0][0]);
        }
        if (!preg_match('~\A\s*/?>\z~',substr($tag,$position))) return $tag;
        $read=function($key) use ($attrs) { return isset($attrs[$key])?$attrs[$key]['value']:null; };
        $changes=$callback($read); $edits=array();
        foreach ($changes as $key=>$value) if (isset($attrs[$key])) {
            $a=$attrs[$key]; $edits[$a['offset']]=array($a['length'],$value===null?'':' '.$key.'="'.esc_attr($value).'"');
        }
        krsort($edits); foreach ($edits as $offset=>$edit) $tag=substr_replace($tag,$edit[1],$offset,$edit[0]);
        return $tag;
    },$html);
    return is_string($result)?$result:$html;
}
function avir_rnw_delete_attribues_in_tag_if_tag_class_exists($html,$tag,$attrName,$className,$attributes,$case_sens=0){
    return avir_rnw_edit_tag_attributes($html,$tag[0],function($read) use ($attrName,$className,$attributes) {
        $class=$read($attrName); $changes=array();
        if (is_string($class)&&stripos($class,$className)!==false) foreach ($attributes as $attr) $changes[$attr]=null;
        return $changes;
    });
}
function avir_rnw_replace_multiple_attribute_vals_in_tag_if_value($html,$tag,$case_sens,$attr_name,$trigger_class,$replacementMap) {
    $replacements=array();
    $result=avir_rnw_edit_tag_attributes($html,$tag[0],function($read) use ($attr_name,$trigger_class,$replacementMap,&$replacements) {
        $value=$read($attr_name); if (!is_string($value)||strpos($value,$trigger_class)===false) return array();
        $original=$value;
        foreach ($replacementMap as $from=>$to) if (strpos($value,$from)!==false) { $value=str_replace($from,$to,$value); $replacements[$from]=$to; }
        return $original!==$value?array($attr_name=>$value):array();
    });
    return array('replacements'=>$replacements,'html'=>$result);
}
function avir_rnw_replace_full_attr_in_tag_if_attrib_val_exist($html,$tag,$attrName,$className,$newClass,$case_sens=1,$replaceTag=1) {
    return avir_rnw_edit_tag_attributes($html,$tag[0],function($read) use ($attrName,$className,$newClass,$replaceTag) {
        $value=$read($attrName); if (!is_string($value)||strpos($value,$className)===false) return array();
        return array($attrName=>$replaceTag?trim($newClass):str_replace($className,$newClass,$value));
    });
}
function avir_rnw_append_class_to_tag_if_class_exists_regex($html,$tag,$attrName,$classToCheck,$classToAdd,$case_sens=0) {
    return avir_rnw_edit_tag_attributes($html,$tag[0],function($read) use ($attrName,$classToCheck,$classToAdd,$case_sens) {
        $value=$read($attrName); if (!is_string($value)) return array();
        $found=$case_sens?strpos($value,$classToCheck):stripos($value,$classToCheck);
        return $found!==false?array($attrName=>$value.' '.$classToAdd):array();
    });
}
function avir_rnw_remove_multiple_attribute_values_in_specified_tag($html,$tag,$case_sens,$attributeNames,$attributeValues) {
    return avir_rnw_edit_tag_attributes($html,$tag[0],function($read) use ($attributeNames,$attributeValues) {
        $changes=array(); foreach (array_unique($attributeNames) as $attr) {
            $value=$read($attr); if (!is_string($value)) continue;
            $new=implode(' ',array_diff(preg_split('/\s+/',trim($value)),$attributeValues));
            if ($new!==$value) $changes[$attr]=$new===''?null:$new;
        } return $changes;
    });
}
function avir_rnw_read_attribute_from_tag_string($html,$tag=array('img','<','>'),$attr='class',$case_sens=0) {
    $value=''; avir_rnw_edit_tag_attributes($html,$tag[0],function($read) use ($attr,&$value) { $v=$read($attr); if ($value===''&&is_string($v)) $value=$v; return array(); }); return $value;
}
function avir_rnw_find_if_class_name_exists_from_multiple_provided($html,$tag,$case_sens,$attr_name,$classNames) {
    $value=avir_rnw_read_attribute_from_tag_string($html,$tag,$attr_name,$case_sens);
    foreach ($classNames as $class) if (strpos($value,$class)!==false) return $class;
    return null;
}
function avir_rnw_clear_float_shortcode() { return '<div style="clear:both;"></div>'; }
function avir_rnw_render_legacy_clear_float($content) {
    if (!is_string($content)||shortcode_exists('clear-float')) return $content;
    // Only standalone legacy markers; do not change attributes, examples, or another plugin's shortcode.
    return preg_replace_callback('~<!--.*?(?:-->|\z)|<(pre|code|script|style|textarea)\b[^>]*>.*?(?:</\1\s*>|\z)|</?[a-z][a-z0-9:_-]*\b(?:"[^"]*"|\'[^\']*\'|[^\'">])*?>|^([ \t]*)\[clear-float\]([ \t]*)$~ims',function($m) { return isset($m[2],$m[3])?$m[2].avir_rnw_clear_float_shortcode().$m[3]:$m[0]; },$content);
}

#======================================================= HTML MANIPULATION ======================================================#

################################################
# IS HTML
################################################
function avir_rnw_is_html($string) {
	if ($string and !is_array($string)) return !(strcmp($string,wp_strip_all_tags($string))==0);
}
################################################
# ADD CLEAR AT THE END OF POST TO PREVENT FLOATING IMAGES FROM CROSSING DIVS
################################################
function avir_rnw_html_finalize_content_output_on_post_render($html) {
	$html .='<div style="clear:both"></div>';
	return $html;
}
################################################
# LINK HTML ELEMENT
################################################
function avir_rnw_link_element($content,$url,$target='_blank',$attr='') {
	if ($content and $url and $target) {
		if ($attr) $attr=' '.$attr;
		$output='<a href="'.esc_url($url).'" target="'.esc_attr($target).'"'.($target==='_blank' ? ' rel="noopener"' : '').$attr.'>';
		$output .=$content;
		$output .='</a>';
		$content=$output;
	}
	return $content;
}
################################################
# EXTRACT A STRING FROM A TAG ATTRIBUTE AFTER A KNEEDLE
################################################
/*
	$html = '<img decoding="async" src="https://www.websiteinvestigator.org/wpa_webinv/wp-content/uploads/police-station-sign-1024x768.jpg" alt="police-station-sign" class="wp-image-138 size-large avir-cust" />';
	$number = extract_number_from_tag($html, $tag = array('img', '<', '>'), 'class', 'wp-image-');
	echo (htmlentities($number)); exit;
*/
function avir_rnw_extract_string_from_tag_attribute($html,$tag,$attrName,$prefix,$case_sens=0){
    $value=avir_rnw_read_attribute_from_tag_string($html,$tag,$attrName,$case_sens);
    return preg_match('/'.preg_quote($prefix,'/').'(\d+)/',$value,$match)?$match[1]:null;
}
################################################
# ADD BULLET/SPACE TO LINES IN ITTERATION
################################################
function avir_rnw_html_add_bull($string,$bl=AVIR_RNW_HTML_BULLET,$nl='',$sp='&nbsp;',$unique_id=NULL) {
	if (!$unique_id) {
		$unique_id='default';
	}
	$unique_id='i_'.$unique_id;
	static $prefix,$var_ids_array;
	if (!is_array($var_ids_array)) $var_ids_array=array();
	if (!isset($var_ids_array[$unique_id])) $var_ids_array[$unique_id]=1;
	if (isset($string) and $string!=='') {
		if ($var_ids_array[$unique_id]==1) $prefix=$bl.$sp; else $prefix=$nl.$bl.$sp;
		$string=$prefix.$string;
		$var_ids_array[$unique_id]++;
		$string='<div class="avir_bl_marg">'.$string.'</div>';
		return $string;
	}
}
################################################
# GENERATE USER ALERT
################################################
/*
	$avir_usr_alerts=array();
	$avir_usr_alerts[]=array('c'=>'success','m'=>'This is a success');
	$avir_usr_alerts[]=array('c'=>'warning','m'=>'This is a warning');
	$res=avir_rnw_user_alerts_html($avir_usr_alerts);
	echo $res; 
*/
function avir_rnw_user_alerts_html($alerts_arr,$return='html') {
	$output=array(); $html='';
	if ($alerts_arr and is_array($alerts_arr) and array_filter($alerts_arr)) {
		$html .="\n".'<div class="avir-form-alerts">';
		$i=1;
		$count=count($alerts_arr);
		foreach ($alerts_arr as $alert) {
			if ($i<$count) $m=' marginb'; else $m='';
			$html.="\n".'
			<div class="avir-alert '.esc_attr($alert['c'].$m).'">
				<span class="avir-closebtn">&times;</span>  
				'.wp_kses_post($alert['m']).'
			</div>';
			$i++;
		}
		$html .="\n".'</div>';
		$output['html']=$html;
	}
	if (isset($return)) {
		if (isset($output[$return])) return $output[$return]; else return NULL;
	} else {
		return $output;
	}
}
################################################
# ADD TEXT TAG COLOR
################################################
// $status=avir_rnw_txt_style(AVIR_RNW_S_NOT_FOUND,'#990000',$tag='b','background-color:white;padding:5px;');
function avir_rnw_txt_style($text,$color,$tag='span',$addStyle='') {
	if (!is_array($text)) {
		$text='<'.$tag.' style="color:'.$color.';'.$addStyle.'">'.$text.'</'.$tag.'>';
	}
	return $text;
}
################################################
# GET ICON TAGS AND PATHS
################################################
// avir_rnw_img_icons('exp_tt_ico')
function avir_rnw_img_icons($type) {
	$html='';
	if ($type=='exp_tt_ico' or $type=='exp_tt_ico_arr') {
		if ($type=='exp_tt_ico') 		$v='avir-info-icon-25x25.png';
		if ($type=='exp_tt_ico_arr') 	$v='avir-info-icon-arrow-25x38.png';
		$html='<img src="'.esc_url(AVIR_RNW_PLUGIN_URLIMAGES.'ui/'.$v).'" class="avir-exp-tt-icon" alt="">';
	}
	return $html;
}




#======================================================= STRINGS ======================================================#

################################################
# IS STRING DIMENSION FORMAT
################################################
/*
	$res=avir_rnw_is_str_dimension_format('1536x156');
	echo $res; exit;
*/	
function avir_rnw_is_str_dimension_format($string) {
	if ($string and !is_array($string)) return preg_match('/^\d+x\d+$/', $string) === 1;
}

################################################
# REPLACE MULTIPLE SPACES WITH ONE
################################################
/*
	$res=avir_rnw_replace_multiple_spaces('this    is     sample    text');
	echo $res; exit;
*/	
function avir_rnw_replace_multiple_spaces($str,$replace=' ') {
    return preg_replace('/\s+/u',$replace,$str);
}
################################################
# UTF8 ucfirst
################################################
if (!function_exists('avir_rnw_ucfirst')) {
	function avir_rnw_ucfirst($str) {
		$pattern='/<[^>]*>(*SKIP)(*F)|\p{L}/u';
		$result=preg_replace_callback($pattern, function($matches) {
			return mb_strtoupper($matches[0]);
		}, $str, 1);
		return $result;
	}	
}
################################################
# STRING STARTS/ENDS WITH
################################################
function avir_rnw_str_ends_with($string,$endStrings) {
	if (!is_array($endStrings)) $endStrings=array($endStrings);
	foreach ($endStrings as $endString) {
		$len=strlen($endString);
		if ($v=(substr($string,-$len)===$endString)) {
			return $v;
			break;
	}
	}
	return false;
}
function avir_rnw_str_starts_with($string,$startString) {
    $len=strlen($startString);
    return (substr($string,0,$len)===$startString);
}
################################################
# STRIP KNEEDLE FROM THE END OF A STRING # LTRIM REMOVE STRING FROM BEGINNING
################################################
/*	
	$str='scaled how to reset phone scaled';
	$str=avir_rnw_strip_string_from_start($str,'scaled');
	echo $str; exit;
*/	
function avir_rnw_strip_string_from_start($source_string,$str_to_remove) {
    if ($source_string and $str_to_remove) {
        $length=strlen($str_to_remove);
        $startOfSourceString=substr($source_string,0,$length);
        if ($startOfSourceString === $str_to_remove) {
            return substr($source_string,$length);
        }
    }
    return $source_string;
}



################################################
# STRIP KNEEDLE FROM THE END OF A STRING # RTRIM REMOVE STRING FROM END
################################################
/*
	$str='how to reset phone scaled';
	$alt=avir_rnw_strip_string_from_end($str,' scaled'); // WP adds file suffix "scaled" after resizing large images
	echo $alt; exit;
*/
function avir_rnw_strip_string_from_end($source_string, $str_to_remove) {
    if ($source_string and $str_to_remove) {
        $length=strlen($str_to_remove);
        $endOfSourceString=substr($source_string,-$length);
        if ($endOfSourceString===$str_to_remove) {
            return substr($source_string,0,-$length);
        }
    }
    return $source_string;
}

################################################
# ALPHA ONLY
################################################
// echo avir_rnw_alphaOnly('ABC, ЦГД, ~!@#$%^&*()_-+{}|<>?,.;:\\/'); exit;
function avir_rnw_alphaOnly($input,$replace='',$allowed_symb=AVIR_RNW_DEFAULT_GEN_TEXTSYMB,$space_tab_linebreak='\s') {
	if (isset($input)) {
		$string=preg_replace('/[^'.$allowed_symb.'\p{L}\p{N}'.$space_tab_linebreak.']/u',$replace,$input);
		if ($string===$input) $string=$input;
		return $string; 
	}
}
################################################
# SANITIZE FILENAMES
################################################
/*	
	$res=avir_rnw_html_sanitize_filename('file-`name.jpg');
	echo '<pre>'.print_r($res,1).'</pre>'; exit;
*/
function avir_rnw_html_sanitize_filename($input,$replace='',$allowed_symb=' ()_-,.*',$space_tab_linebreak='') {
	if (isset($input)) {
		$string=preg_replace('/[^'.preg_quote($allowed_symb).'\p{L}\p{N}'.$space_tab_linebreak.']/u',$replace,$input);
		if ($string===$input) $string=$input;
		return $string; 
	}
}
################################################
# SANITIZE CLASS NAME LIST
################################################
function avir_rnw_html_sanitize_class_name_list($input,$replace='',$allowed_symb='_\-,') {
	return avir_rnw_alphaOnly($input,$replace='',$allowed_symb);
}
################################################
# SANITIZE CLASS NAMES AND ALLOW DATA TOKENS
################################################
function avir_rnw_html_class_and_token_values_list($input,$replace='',$allowed_symb='_\-,{}') {
	return avir_rnw_alphaOnly($input,$replace='',$allowed_symb);
}
################################################
# FILTER ALLOWED IMAGE SIZE TOKENS
################################################
function avir_rnw_sanitize_img_token_list($input,$replace='',$allowed_symb=' _\-,',$space_tab_linebreak='') {
	return avir_rnw_alphaOnly($input,$replace='',$allowed_symb,'');
}
################################################
# NUMBERS & COMMAS ONLY
################################################
// $img_ids=avir_rnw_allow_digit_commas('732,dsf,,,2dd2,3,,33','',1);
function avir_rnw_allow_digit_commas($str,$replace='',$trim_dup_sep=true) {
	if (!is_array($str)) 	$str=preg_replace('/[^0-9,\,]+/',$replace,$str);
	if ($trim_dup_sep) 		$str=avir_rnw_remove_dup_str($str,',');
	return $str; 
}
################################################
# REMOVE DUPLICATE STRINGS
################################################
/*	
	$res=avir_rnw_remove_dup_str('732,dsf,,,,,,,,,2dd2,3,,33',',',1);
	echo $res; exit;
*/
function avir_rnw_remove_dup_str($str,$separator=',',$drop_empty=0) {
	if (!is_array($str)) {
		$v=explode($separator,$str);
		$v=array_unique($v);
		if ($drop_empty) $v=array_filter($v);
		$v=array_values($v);
		$str=implode($separator,$v);
	}
    return $str;
}
################################################
# REMOVE EMPTY STRINGS FROM DELIMITED LIST
################################################
/*	
	$res=avir_rnw_remove_dup_str('732,dsf,,,,,,,,,2dd2,3,,33',',',1);
	echo $res; exit;
function avir_remove_empty_str($str,$separator=',') {
	if (!is_array($str)) {
		$v=explode($separator,$str);
		$v=array_filter($v);
		$v=array_values($v);
		$str=implode($separator,$v);
	}
    return $str;
}
*/

################################################
# REMOVE EMPTY AND DUPLICATE STRINGS FROM DELIMITED LIST
################################################
/*	
	$res=avir_rnw_remove_dup_str('732,dsf,,,,,,,,,2dd2,3,,33',',',1);
	echo $res; exit;
*/
function avir_rnw_remove_empty_dup_str($str,$separator=',') {
	if (!is_array($str)) {
		$str=avir_rnw_remove_dup_str($str,$separator=',',$drop_empty=1);
	}
    return $str;
}


################################################
# VALIDATE ALLOWED TAGS TO CLEAR FLOATS
################################################
// $img_ids=avir_rnw_validate_clear_float_tags('h1,E2,h3','h1,h2,h3');
function avir_rnw_validate_clear_float_tags($str,$tags) {
	if ($str!='' and $tags!='') {
		$str_arr=avir_rnw_list_to_array($str);
		$tags_arr=avir_rnw_list_to_array($tags);
		foreach ($str_arr as $key=>$val) {
			if (!$val or !in_array($val,$tags_arr)) {
				unset($str_arr[$key]);
			}
		}
		$str=implode(',',$str_arr);
	}
    return $str;
}
################################################
# ENCODE LEADING/TRAILING SPACE FOR DB SAN RETENTION
################################################
function avir_rnw_ld_sp($str) { // encode/decode lead space for sanitizing
	return avir_rnw_trailsp($str,1);
}
function avir_rnw_tr_sp($str) { // encode/decode trail space for sanitizing
	return avir_rnw_trailsp($str,2);
}
function avir_rnw_trailsp($str,$lead_trail) {
	$ws='(ws063023ws)';
	if ($lead_trail==1) { $func='ltrim'; }
	if ($lead_trail==2) { $func='rtrim'; }
	if (!is_array($str)) {
		if ($v=str_replace($ws,' ',$str) and $v<>$str) {
			$str=$v; 
		} else {
			$trimmed=$func($str);
			if ($str!==$trimmed) {
				if ($lead_trail==1) $str=$ws.$trimmed;
				if ($lead_trail==2) $str=$trimmed.$ws;
			}
		}
	}
	return $str;
}
################################################
# TRIM STRING AFTER X OCCURANCE OF A KNEEDLE
################################################
/*
	$str="This,is,a,sample,sentence,that,will,be,cut,after,the,sixth,comma.";
	echo avir_rnw_trim_string_after_x_occurance($str,',',6); exit;
*/
function avir_rnw_trim_string_after_x_occurance($string,$kneedle=',',$count=0) {
	$kneedle_cnt=0;
	if ($string) {
		$words=explode(",",$string);
		if (is_array($words)) {
			$res=''; $c=0;
			foreach($words as $word) {
				$res .=$word.$kneedle;
				$c++;
				if ($c==$count) break;
			}
			$string=rtrim($res,$kneedle);
		}
	}
	return $string;
}
################################################
# STRIP ALL TYPE OF WHITE SPACES
################################################
/*
	$text='  string   white space + ';
	$res=avir_strip_white_space($text,'');
	echo $res; exit;
function avir_strip_white_space($str,$replace='') {
	if ($str) {
		$str=preg_replace("@[ 　]@u",$replace,$str);// urldecode($str), strip Japanese full-width white space "　"
	}
	return $str;
}
*/

################################################
# ENCODE/DECODE WHITE SPACE FOR SPACELESS STRING MANIPULATION
################################################
/*
	$text='  string   white space + ';
	$res=avir_enc_dec_white_space($text,$enc_dec=1); // 1-encode, 2-decode
	echo $res; exit;
function avir_enc_dec_white_space($str,$enc_dec=1) {
	$encode_str='_'; // ~|@|`
	if ($str) {
		if ($enc_dec==1) {
			$str=avir_strip_white_space($str,$encode_str);
		} elseif ($enc_dec==2) {
			$str=str_replace($encode_str,' ',$str);
		}
	}
	return $str;
}
*/
################################################
# STRIP SPACES, TABS, NEW LINES
################################################
/*
	$text='  string   white space + ';
	$res=avir_rnw_strip_spaces_tabs_new_lines($text,'');
	echo $res; exit;
*/
function avir_rnw_strip_spaces_tabs_new_lines($str,$rep='') {
	return avir_rnw_replace_multi_spaces($str,array('spaces'=>1,'tabs'=>1,'newlines'=>1),array($rep,$rep,$rep));
}

################################################
# REPLACE MULTIBYTE MULTI SPACES/TABS/NEW LINES
################################################
/*
	$text='  string   white space + ';
	$res=avir_rnw_replace_multi_spaces($text); // 1-encode, 2-decode
	echo $res; exit;
*/
function avir_rnw_replace_multi_spaces($str,$func=array('spaces'=>1,'tabs'=>1,'newlines'=>1),$replace=array(' ',' ',' ')) {
	if ($str) {
		if ($func['spaces']==1 and $func['tabs']==1 and $func['newlines']==1) {
			$str=preg_replace('/\s+/u',		$replace[0], $str); // Spaces, tabs, new lines
		} else {
			if ($func['newlines']==1) 	$str = preg_replace('/\n\r+/', 	$replace[2], $str); // Lines
			if ($func['tabs']==1) 		$str = preg_replace('/\t+/', 	$replace[1], $str); // Tabs
			if ($func['spaces']==1) 	$str = preg_replace('/ {2,}/u', $replace[0], $str);	// Spaces
		}
	}
	return $str;
}


################################################
# SHOW DIFFERENCES BETWEEN STRINGS
################################################
/*
	executed via: show_not_allowed_diff
	
	$string1="this is string 1";
	$string2=" this IS string 2";
	$html=avir_rnw_html_show_string_differences($string1,$string2);
	echo '<pre>'.print_r($html,1).'</pre>'; exit;
*/
function avir_rnw_html_show_string_differences($string1,$string2,$ignore_str='') {
	$output='';
	if ($ignore_str<>'') $ignore_arr=explode(',',$ignore_str); else $ignore_arr=array();
	$strlen1=mb_strlen($string1,'UTF-8');
	$strlen2=mb_strlen($string2,'UTF-8');
	$maxLength=max($strlen1, $strlen2);
	
	$a=-1; $b=-1;
	$difference=false;
	for ($i=0; $i < $maxLength; $i++) {
		$a++; $b++;
		if ($difference) {
			$_char1=mb_substr($string1, $a, 1, 'UTF-8');
			$_char2=mb_substr($string2, $b, 1, 'UTF-8');
			if ($_char1!==$_char2) {
				$_char1=mb_substr($string1, $a-1, 1, 'UTF-8');
				$_char2=mb_substr($string2, $b, 1, 'UTF-8');
				if ($_char1===$_char2) {
					$a--;
				}
				$_char1=mb_substr($string1, $a, 1, 'UTF-8');
				$_char2=mb_substr($string2, $b-1, 1, 'UTF-8');
				if ($_char1===$_char2) {
					$b--;
				}
			}
		}
		$char1=mb_substr($string1, $a, 1, 'UTF-8');
		$char2=mb_substr($string2, $b, 1, 'UTF-8');
		if ($char1===$char2) {
			$output .= $char1;
			$difference=false;
		} else {
			if ($strlen1>$strlen2) $v=$char1; else $v=$char2;
			$difference=true;
			if (!in_array($char1,$ignore_arr) and !in_array($char2,$ignore_arr)) {
				//$v=trim(stripslashes($v));
				if ($v!=='') $v="<span style='color:#000;background-color:yellow;border:1px dotted #000;padding:0px 2px;margin:1px;'>$v</span>";
			}
			$output .= $v;
		}
	}
	return $output;
}
/*

	$string1="thumbnail,medium,medium_large,la rge,1536x1536,2048x2048,blo gus-slider-full,";
	$string2="thumbnail,medium,med ium_large,large,1536x1536,2048x2048,blogus-slider-full,";
	$html=avir_html_show_words_differences($string1,$string2,$ign_str);
	echo $html; exit;

function avir_html_show_words_differences($string1, $string2) {
    
	//$string1=avir_rnw_replace_multi_spaces($string1);
	//$string2=avir_rnw_replace_multi_spaces($string2);
	$words1 = preg_split('/[\s+|,]/', $string1);
    $words2 = preg_split('/[\s+|,]/', $string2);
    $output = '';
    
    $length = max(count($words1), count($words2));
	$a=0; $b=0;
    for ($i = 0; $i < $length; $i++) {
		
        $word1 = isset($words1[$a]) ? $words1[$a] : '';
        $word2 = isset($words2[$b]) ? $words2[$b] : '';
       // echo $word1;
		//echo "\n".$word2;
		//exit;
        if ($word1 === $word2) {
            $output .= $word1 . ' ';
        } else {
			$diff=avir_rnw_html_show_string_differences($word1,$word2);
            $output .= $diff.' ';
			$b++;
           //$output .= '<span style="background-color: yellow;">' . $word2 . '</span> ';
        }
		$a++; $b++;
    }
    
    return rtrim($output);
}
*/

#======================================================= ARRAYS ======================================================#

################################################
# LIST TO ARRAY # STRING TO ARRAY
################################################
function avir_rnw_list_to_array($list,$delimeter=',',$remove_dups=0,$trim=1,$drop_whitespace=0) {
	$array=explode($delimeter,(string)$list);
	if ($remove_dups==1) 		$array=array_unique($array);
	if ($trim==1) 				$array=array_map('trim',$array);
	if ($drop_whitespace==1) 	$array=avir_rnw_trim_whitespace_array_values($array);
	return $array;
}
################################################
# REMOVE ARRAY EMPTY OR WHITESPACE DATA
################################################
function avir_rnw_trim_whitespace_array_values($array) {
	return array_filter($array, function($value) {
		return trim($value) !== '';
	});
}
################################################
# SEARCH ARRAY BY VALUE
################################################
function avir_rnw_search_arr_by_keyval($array,$key,$val) {
	$return=array();
	if (is_array($array) and array_filter($array) and $key!==NULL and $val!==NULL) {
		foreach ($array as $arr) {
			if ($arr[$key]===$val) {
				$return=$arr;
				break;
			}
		}
	}
	return $return;
}
################################################
# SANITIZE RECURSIVE ARRAYS
################################################
// $_POST=avir_rnw_sanitize_array_recursive($_POST);
function avir_rnw_sanitize_array_recursive($array) {
    if (is_array($array)) {
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $array[$key] = avir_rnw_sanitize_array_recursive($value);
            } else {
                // Sanitize the string by encoding special characters
                $array[$key] = filter_var($value, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            }
        }
    } else {
        // Sanitize the string by encoding special characters
        $array = filter_var($array, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }
    return $array;
}






#======================================================= WP DB UPDATES ======================================================#

################################################
# GET OR UPDATE IMAGE META DATA
################################################
/*
	get_update: 1-read, 2-read and merge update, 3-update from $merge_attrib and do not read

	$attributes=array('width'=>800,'height'=>600,'filesize'=>555);
	$attributes['sizes']['medium']['filesize']=666;
	$res=avir_rnw_get_update_image_meta($image_id=1298,$attributes,$get_update=2);
	echo '<pre>'.print_r($res,1).'</pre>'; exit;
*/
function avir_rnw_get_update_image_meta($image_id,$merge_attrib,$get_update=0) {
	$failed=false;
	$return=array();
	$exist_meta=array();
	$update_meta=array();
	if ($get_update and $image_id) {
		if ($get_update==1 or $get_update==2) {
			$exist_meta=get_post_meta($image_id,'_wp_attachment_metadata',true);
			$update_meta=$exist_meta;
		}
		if (is_array($update_meta) and array_filter($update_meta) and is_array($merge_attrib)) {
			if ($get_update==2) $update_meta=array_replace_recursive($update_meta,$merge_attrib);
			if ($get_update==3) $update_meta=$merge_attrib;
			if ($get_update==2 or $get_update==3) {
				if (!update_post_meta($image_id,'_wp_attachment_metadata',$update_meta)) $failed=61923044534;
			}
		}
	}
	$return['failed=']=$failed;
	$return['image_id=']=$image_id;
	$return['exist_meta']=$exist_meta;
	$return['update_meta']=$update_meta;
	return $return;
}
################################################
# DELETE OPTIONS
################################################
function avir_rnw_delete_options_list($list) {
	$arr=avir_rnw_list_to_array($list);
	if (is_array($arr) and array_filter($arr)) {
		foreach ($arr as $unset) {
			delete_option($unset);
		}
	}
}
?>