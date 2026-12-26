<?php
if (!defined('ABSPATH')) exit;
add_action("admin_menu", "avir_rnw_add_menu_item");

################################################
# PLUGIN OPTIONS PAGE
################################################
function avir_rnw_size_wtm_page_options() {
    if (!current_user_can('manage_options')) return;
    $stage='initializing settings';
    $config_lock=avir_rnw_config_lock();
    if (is_wp_error($config_lock)) {
        echo '<div class="wrap"><h1>'.esc_html__('AVIR Image Tools','avir-image-resize-watermark-optimize').'</h1><div class="notice notice-warning inline"><p><strong>'.esc_html__('Settings are temporarily unavailable','avir-image-resize-watermark-optimize').'</strong></p><p>'.esc_html($config_lock->get_error_message()).'</p><p>'.esc_html__('This attempt did not save any changes. When settings reopen, check what is already saved and enter any remaining changes. Select your logo again if needed.','avir-image-resize-watermark-optimize').'</p>'.wp_kses_post(avir_rnw_config_retry_html(AVIR_RNW_PLUGIN_SETTINGS_URL)).'</div></div>';
        return;
    }
    try {
        avir_rnw_render_settings_page($stage);
    } catch (Throwable $error) {
        // Keep server details out of the browser. Do not imply that earlier writes were rolled back.
        // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Report an unexpected failure without recording form values or image data.
        error_log('AVIR Image Tools settings: '.$stage.'; '.get_class($error).' in '.basename($error->getFile()).':'.$error->getLine());
        echo '<div class="wrap"><h1>'.esc_html__('AVIR Image Tools','avir-image-resize-watermark-optimize').'</h1><div class="notice notice-error"><p>'.esc_html__('We could not finish updating your settings. Some changes may already be saved. Open settings again to check them before retrying. If this keeps happening, contact support.','avir-image-resize-watermark-optimize').'</p><p><a class="button button-secondary" href="'.esc_url(AVIR_RNW_PLUGIN_SETTINGS_URL).'">'.esc_html__('Reload settings','avir-image-resize-watermark-optimize').'</a></p></div></div>';
    } finally { avir_rnw_config_unlock($config_lock); }
}

// A failed POST must render a notice instead of returning an empty admin page.
function avir_rnw_settings_submission_error() {
    // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Presence check only, to recognize an interrupted submission before validating its nonce.
    if (avir_rnw_request_method() !== 'POST' && !$_POST) return '';
    // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Presence check only, including PHP's empty POST when upload limits are exceeded.
    if (!$_POST && !$_FILES) return __('Your changes did not reach WordPress. If you selected a large logo, try a smaller file. Nothing was saved.','avir-image-resize-watermark-optimize');
    // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Detect the form marker without using its value. Nonce checked immediately below.
    if (!isset($_POST['save_options']) && !isset($_POST['avir_rnw_settings_form'])) return __('Your settings could not be saved. Reload this page, enter your changes and try again.','avir-image-resize-watermark-optimize');
    $nonce=isset($_POST['avir_nonce']) && is_string($_POST['avir_nonce']) ? sanitize_text_field(wp_unslash($_POST['avir_nonce'])) : '';
    if (!wp_verify_nonce($nonce,'avir-wtm-resize')) return __('Your settings page is no longer current. Reload the page and enter your changes again. Select your logo again if needed. Nothing was saved.','avir-image-resize-watermark-optimize');
    foreach ($_POST as $value) if (!is_scalar($value)) return __('WordPress could not read your changes. Reload this page and try again. Nothing was saved.','avir-image-resize-watermark-optimize');
    return '';
}

function avir_rnw_render_settings_page(&$stage) {
	if (!function_exists('mb_strtoupper') || !function_exists('mb_strtolower') || !function_exists('mb_strlen') || !function_exists('mb_substr')) {
		echo '<div class="wrap"><div class="notice notice-error"><p>'.esc_html__('Enable the PHP mbstring extension to edit these settings. Your existing settings have been retained.','avir-image-resize-watermark-optimize').'</p></div></div>';
		return;
	}
	
	$reset_to_defaults=0;		$success=0; 
	$del_opt_before_form=''; 	$del_opt_after_form='';
	$avir_usr_alerts=array(); 	$avir_validate_form=array();  $updated_options=array(); $form_err_input_ids=array();
	
    $stage='validating request';
    $submission_error=avir_rnw_settings_submission_error();
    $post=array(); $files=array();
    if (!$submission_error && avir_rnw_request_method()==='POST') {
        // The controller above verifies the nonce and scalar shape. The legacy field validator and text watermark validator below validate every stored value separately.
        // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Authenticated form, field-specific validation; preserve spaces and characters in allowed fields.
        $post=$_POST;
        // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Upload metadata is checked in avir_rnw_upload_watermark_image() before any file operations.
        $files=$_FILES;
    }
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only recovery notice; no user-controlled data is displayed or written.
    $retry_requested=isset($_GET['avir_check_save']) && $_GET['avir_check_save']==='1';
    if ($submission_error) $avir_usr_alerts[]=array('c'=>'critical','m'=>esc_html($submission_error));
    elseif (!$post && $retry_requested) $avir_usr_alerts[]=array('c'=>'success','m'=>esc_html__('You can save your settings again. Check your saved settings, enter any remaining changes and select your logo again if needed.','avir-image-resize-watermark-optimize'));

    // Check only on this plugin screen, without changing settings or existing media.
    $upload=wp_get_upload_dir();
    if (!empty($upload['basedir']) && is_dir($upload['basedir'])) {
        $test=avir_rnw_processing_temp(trailingslashit($upload['basedir']).'avir-storage-check');
        if ($test) wp_delete_file($test);
        else $avir_usr_alerts[]=array('c'=>'warning','m'=>esc_html__('Your website cannot safely save processed images right now. Your original files will be kept. Ask your hosting provider to make a private temporary directory available on the same storage as your uploads. You can still change your settings.','avir-image-resize-watermark-optimize'));
    }

	// Check GD library
	$avir_gd_enable=function_exists('gd_info') ? true : false;
	if (!$avir_gd_enable) {
		$avir_usr_alerts[]=array('c'=>'alert','m'=>avir_rnw_ucfirst(AVIR_RNW_A_ENABLE_GD_LIBRPHP));
	
	// Set initial options values
	} else {
        if ($submission_error) {
            // Render the existing configuration without processing this request.
        } elseif ($avir_gd_enable and !$post) {
			$r=avir_rnw_settings_defaults(2); # 4565424568789
			if (isset($r['first_defaults_reset']) and $r['first_defaults_reset']==1) {
				$reset_to_defaults=1;
				$avir_usr_alerts[]=array('c'=>'info','m'=>avir_rnw_ucfirst($r['status_text']));
			}
        } elseif ($avir_gd_enable && $post && (isset($post['save_options']) || isset($post['avir_rnw_settings_form']))) {
			// Reset options to defaults
			if (isset($post['reset_to_defaults']) and $post['reset_to_defaults']==1) {
				$reset_to_defaults=2;
				$r=avir_rnw_settings_defaults(1);
				$avir_usr_alerts[]=array('c'=>'warning','m'=>avir_rnw_ucfirst($r['status_text']));
			// Update options
			} else {
				$success=1;
				$posted_vars=array(); $update_arr=array();
                $stage='validating settings';
				$avir_validate_form=avir_rnw_validate_form_submission($post,$files);
				if (isset($avir_validate_form['posted_vars']))			$posted_vars=$avir_validate_form['posted_vars']; 
				if (isset($avir_validate_form['update_arr'])) 			$update_arr=$avir_validate_form['update_arr']; 
				if (isset($avir_validate_form['form_err_input_ids']))	$form_err_input_ids=$avir_validate_form['form_err_input_ids']; 
				
                // Validate the new fields before any options or media are modified.
                $text_settings=avir_rnw_text_options();
                $text_error='';
                if (isset($post['avir_rnw_wm_mode'])) {
                    $input=array();
                    foreach (array_keys(avir_rnw_text_defaults()) as $key) $input[$key]=isset($post['avir_rnw_wm_'.$key]) && is_string($post['avir_rnw_wm_'.$key]) ? wp_unslash($post['avir_rnw_wm_'.$key]) : null;
                    $text_settings=avir_rnw_validate_text_options($input);
                    if (!$text_settings) $text_error=__('Enter valid text watermark settings (up to 150 characters, size 1 to 20%, and a valid color). No settings were saved.','avir-image-resize-watermark-optimize');
                    elseif ($text_settings['mode']==='text' && !empty($update_arr['avir_watermark_enable']) && ($text_settings['text']==='' || !avir_rnw_text_font_usable($text_settings))) $text_error=__('Enter watermark text and choose a font/style supported by your server. The built-in bitmap option accepts ASCII text. No settings were saved.','avir-image-resize-watermark-optimize');
                    else {
                        $update_arr['avir_rnw_text_watermark']=$text_settings;
                        $update_arr['avir_rnw_text_watermark_save_db']=1;
                    }
                }
                if ($text_error || !empty($avir_validate_form['form_stops'])) {
                    $success=0;
                    $avir_usr_alerts[]=array('c'=>'critical','m'=>esc_html($text_error?:__('Correct the highlighted settings. No settings were saved.','avir-image-resize-watermark-optimize')));
                    if (!$text_error) foreach ($avir_validate_form['form_stops'] as $error_message) $avir_usr_alerts[]=array('c'=>'critical','m'=>wp_kses_post($error_message));
                    if ($text_error) $form_err_input_ids[]='watermark_text_settings';
                    if (is_array($text_settings)) $text_form_draft=$text_settings;
                } else {
				// Save options
				if (1) {
					//if (!$update_arr['avir_watermark_enable']) $del_opt_before_form='avir_remove_ign_str_alt';
					$create_delete=''; 
					$wmf_prev=get_option('avir_watermark_file');
					$operation=isset($posted_vars['wtm_image_oper']) && is_string($posted_vars['wtm_image_oper']) ? sanitize_key($posted_vars['wtm_image_oper']) : 'keep_existing';
					if ($text_settings['mode']==='text') $operation='keep_text';
                    elseif ($operation!=='delete' && isset($files['wm_img']['error']) && $files['wm_img']['error']!==UPLOAD_ERR_NO_FILE) $operation='update';
                    $update_arr['avir_watermark_file']=$wmf_prev;
					$update_arr['avir_watermark_file_save_db']=0;
					if ($operation=="delete") {
						$create_delete='delete'; 
						$del_opt_before_form='avir_watermark_enable,avir_watermark_file';
					} elseif ($operation=="update") {
						$create_delete='create';
                        $stage='uploading graphic watermark';
						$new_watermark=avir_rnw_upload_watermark_image(isset($files['wm_img'])?$files['wm_img']:null);
						if (is_array($new_watermark) && empty($new_watermark['error']) && !empty($new_watermark['file'])) {
							$update_arr['avir_watermark_file']=$new_watermark;
							$update_arr['avir_watermark_file_save_db']=1;
						} else {
							$create_delete='';
							$success=0;
							$update_arr['avir_watermark_file_save_db']=0;
                            $reason=is_array($new_watermark) && !empty($new_watermark['error']) && is_string($new_watermark['error']) ? ' '.$new_watermark['error'] : '';
                            $avir_usr_alerts[]=array('c'=>'critical','m'=>esc_html(__('The watermark could not be uploaded. Your previous watermark is still in place. No settings were saved.', 'avir-image-resize-watermark-optimize').$reason));
						}
					} elseif ($operation=='keep_existing' and 
														 isset($files['wm_img']['error']) and !$wmf_prev) {
						$del_opt_after_form='avir_watermark_enable,avir_watermark_file';
					}
					if ($success && is_array($update_arr)) {
                        $stage='saving options';
						
						foreach ($update_arr as $k=>$v) {
							if (isset($update_arr[$k.'_save_db'])) $save_db=($update_arr[$k.'_save_db']); else $save_db=0;
							if ($save_db==1) {
								$o=get_option($k);
								if ($o!==$v) {
									update_option($k,$v);
								}
								
								$updated_options[$k]=$v;
							}
						}

					}
				}
                $stage='processing requested batch';
				// Batch process images
				$proc_batch_img_numbers=NULL;
				if ($success && isset($update_arr[($v='avir_proc_batch_img_numbers')]) and $proc_batch_img_numbers=$update_arr[$v]) {
					$img_ids_arr=avir_rnw_list_to_array($proc_batch_img_numbers,',',1);
					if (is_array($img_ids_arr) and array_filter($img_ids_arr)) {
						$_resize_enabled=get_option('avir_resize_enable');
						$_watermark_enabled=get_option('avir_watermark_enable');
						$critical_stop=0;
						if (!$_resize_enabled and !$_watermark_enabled)  {
							$critical_stop=1;
							$avir_usr_alerts[]=array('c'=>'critical','m'=>avir_rnw_ucfirst(AVIR_RNW_A_BATCH_IMIDS_NENAB));
						}
						if ($critical_stop==0) {
							$processed_img=''; $result_state='warning'; $lnHg='line-height:2em;'; $text=AVIR_RNW_A_PROCESSED_IMG_STA;
							sort($img_ids_arr);
							foreach (array_slice($img_ids_arr,0,20) as $img_id) {
								$img_id=ltrim($img_id,0); $file='';
								if (!empty($img_id) && ctype_digit((string)$img_id) && current_user_can('edit_post', (int)$img_id) && wp_attachment_is_image((int)$img_id)) {
									$res=avir_rnw_process_upload(array(),(int)$img_id,'batch');
									if (isset($res['file'])) $file=trim($res['file']);
									if (isset($res['filesize']) and $res['filesize'] and $file) {
										$result_state='success';
										$status=avir_rnw_txt_style(AVIR_RNW_W_PROCESSED,'#FFFF00','b',$lnHg);
										$file=' ('.$file.')';
									} elseif (isset($res['image_size_warn']) and $v=$res['image_size_warn']) {
										$status=$v;
									} else {
										$status=avir_rnw_txt_style(AVIR_RNW_S_NOT_FOUND,'#FF0000','b','background-color:#FFF;padding:2px 4px;'.$lnHg);
									}
									$v=str_replace(
										array('%IMAGE_ID%',	'%IMAGE_PATH%',	'%STATUS%'), 
										array(esc_html($img_id),		esc_html($file),			$status), AVIR_RNW_A_PROCESSED_IMG_STA
									);
									$processed_img .=avir_rnw_html_add_bull($v,'','','&nbsp;','batch');
								}
							}
							$processed_img .='<br>'.str_replace(array('%IMAGE_ID%'),
																	  array(esc_html($proc_batch_img_numbers)),AVIR_RNW_A_PROCESSED_IMG_SII);
							if ($result_state=='success') $text=AVIR_RNW_A_PROCESSED_IMG_FIL; else $text=AVIR_RNW_A_PROCESSED_IMG_FIN;
							if ($processed_img) {
								$processed_img='<b>'.mb_strtoupper($text).'</b>'.$processed_img;
								$avir_usr_alerts[]=array('c'=>$result_state,'m'=>$processed_img);
							}
						}
					}
				}
				// Cycle through all alerts
				$alert_groups=array('form_stops'=>'critical','form_warnings'=>'warning');
				foreach ($alert_groups as $k=>$v) {
					if (isset($avir_validate_form[$k]) and $r=$avir_validate_form[$k]) {
						if ($k==='form_stops') {
							$r=array_merge(array('alert_title'=>'<b>'.mb_strtoupper(AVIR_RNW_W_IMPORTANT).'!</b><br>'),$r);
						}
						if ($v=='critical') {
							$success=0;
						}
						if (is_array($r) and array_filter($r)) {
							$html='';
							foreach($r as $ak=>$al) {
								if ($ak=='alert_title') $html .=$al; else $html .=avir_rnw_html_add_bull($al,AVIR_RNW_HTML_BULLET,'','&nbsp;','validation');
							}
							$avir_usr_alerts[]=array('c'=>$v,'m'=>wp_kses_post($html));
						}
					}
				}
                } // valid text settings
            }
        // Creation is lazy: the processing path already creates the hash-keyed cache on demand.
        // Saving a logo does not need a second GD decode/resample operation.
        if ($reset_to_defaults) $create_delete=''; elseif (!isset($create_delete)) $create_delete='';
        if ($create_delete==='delete') {
            $stage='removing requested watermark';
			$mp=(int)get_option('avir_watermark_percentage');
			$wfile='';
			if ($create_delete==='delete' && !empty($wmf_prev['file'])) $wfile=$wmf_prev['file'];
			if (!$wfile && isset($update_arr['avir_watermark_file']) and $fl_arr=$update_arr['avir_watermark_file']) {
				if (isset($fl_arr['file']) and $v=$fl_arr['file']) $wfile=$v;
			}
			if (!$wfile) {
				$r=get_option('avir_watermark_file');
				if (isset($r['file']) and $mp) 		$wfile=$r['file'];
				elseif (isset($wmf_prev['file'])) 	$wfile=$wmf_prev['file'];
			}
			if ($wfile and $create_delete) avir_rnw_generate_watermark_files($wfile,$mp,$create_delete);
		}
		if ($success) {
			if (array_keys($updated_options)) {
				$v=AVIR_RNW_A_OPTIONS_UPDATED; 
				$c='success';
				// Save the current version's settings snapshot in the database.
                $stage='saving configuration snapshot';
				avir_rnw_save_plugin_config(array());
				
			} else {
				$v=AVIR_RNW_A_OPTIONS_NOUPDATE;
				$c='info';
			}
			$avir_usr_alerts=array_merge(array(array('c'=>$c,'m'=>avir_rnw_ucfirst($v))),$avir_usr_alerts);
		}
        avir_rnw_delete_options_list($del_opt_before_form);
        } // valid settings submission
    } // GD available
    $stage='rendering settings';
	$plg_alerts=avir_rnw_user_alerts_html($avir_usr_alerts);
	$res=avir_rnw_form_body(array('validation_results'=>$avir_validate_form,'form_inputs_err'=>$form_err_input_ids,'text_form_draft'=>isset($text_form_draft)?$text_form_draft:null));
	$avir_rnw_form_body=$res['form_body'];
	$guide_url=admin_url('admin.php?page='.AVIR_RNW_ADMIN_PGT_SETTINGS.'-guide');
	$found_show_tabs=$res['found_show_tabs'];
	avir_rnw_delete_options_list($del_opt_after_form);


	if (!$avir_gd_enable) $form_state=' disabled="disabled"'; else $form_state='';
	global $wp_version;
	
	if (AVIR_RNW_PLG_DEBUG===true) $mc='avir-admin-main-disabled'; else $mc='avir-admin-main';
	$output='
	<div class="'.$mc.'">
		<div class="avir-sett-cont">
			<div class="wrap avir-sett-wrap">
				<div class="avir-plg-ttl par">
					<div class="avir-plg-ttl ttl">
						<h1>'.AVIR_RNW_PLUGIN_TITLE.' > '.avir_rnw_ucfirst(AVIR_RNW_W_SETTINGS).'</h1>
						<span class="avir-plg-ttl desc">'.AVIR_RNW_PLUGIN_DESCR.'</span><p><a href="'.esc_url($guide_url).'" target="_blank" rel="noopener">'.esc_html__('Setup & User Guide','avir-image-resize-watermark-optimize').'</a></p>
					</div>
					<div class="avir-plg-ttl logo">
						<img src="'.esc_url(AVIR_RNW_PLUGIN_URL.'images/ui/avir-rnw-logo-120x120.png').'" width="50" height="50" alt="">
						<div class="avir-plg-ttl by">'.AVIR_RNW_PLUGIN_DEVLP.'</div>
					</div>
					<div style="clear:both;"></div>
				</div>';
				$output.='<div class="notice notice-info inline"><p>'.esc_html__('Start with watermarking or resizing. Save your settings and test a spare image. Enable responsive layouts, lightbox and theme tweaks individually; check an existing article on desktop and mobile after each change.','avir-image-resize-watermark-optimize').'</p></div>';
                if ($v=$plg_alerts) 
			$output .='<div class="avir-form-alerts">'.$plg_alerts.'</div>';
			$output .=avir_rnw_feature_summary($success);
            $output .='
				<fieldset class="avir-ui-tabs-fs"'.$form_state.'>
				<form id="avir_r_settings" data-save-message="'.esc_attr__('Updating settings...','avir-image-resize-watermark-optimize').'" data-batch-message="'.esc_attr__('Processing images...','avir-image-resize-watermark-optimize').'" data-reset-message="'.esc_attr__('Restoring default settings...','avir-image-resize-watermark-optimize').'" method="post" enctype="multipart/form-data" action="'.esc_url(AVIR_RNW_PLUGIN_SETTINGS_URL).'" autocomplete="off">
                    <input type="hidden" name="avir_rnw_settings_form" value="1">
					'.$avir_rnw_form_body.'';
			$output .='
					<div class="avir-submit-div-center"><input id="save_options" name="save_options" class="avir-submit-button" type="submit" value="'.AVIR_RNW_E_SAVE_BUTTON.'" ></div>
					'.wp_nonce_field('avir-wtm-resize','avir_nonce',true,false).'
				</form>
				</fieldset>
			</div>
			<div style="margin:10px 10px;padding:0px 10px;background-color:#EEE;color:#000;border-radius:5px;opacity:90%;">
				<p id="footer-left" class="alignleft">
					<span id="footer-thankyou">Thank you for creating with <a href="https://wordpress.org/">WordPress</a>.</span>
				</p>
				<p id="footer-upgrade" class="alignright">Version '.esc_html($wp_version).'</p>
			<div class="clear"></div>
		</div>
    </div>
	';
	
	$switchTab='tabid_watermark_block';   // show_all_tabs
	if (isset($post['tab_selected_id']) && is_string($post['tab_selected_id']) && $v=preg_replace('/[^a-z0-9_,]/','',wp_unslash($post['tab_selected_id']))) {
		$allowed_tabs=array('show_all_tabs'); foreach (avir_rnw_form_elements_blocks(null) as $block) $allowed_tabs[]='tabid_'.$block['table_id'];
        $requested=array_intersect(explode(',',$v),$allowed_tabs); if ($requested) $switchTab=implode(',',$requested);
	}
	if (!$success && is_array($found_show_tabs) and $found_show_tabs) {
		$arr=array();
		foreach ($found_show_tabs as $k=>$v) {
			$arr[]='tabid_'.$k;
		}
		$switchTab=implode(',',$arr); 
	}
    $output.='<input type="hidden" id="avir-rnw-initial-tab" value="'.esc_attr($switchTab).'">';
    echo wp_kses($output,avir_rnw_settings_allowed_html());
}

/** Allow the native settings form controls without permitting scripts or inline event handlers. */
function avir_rnw_settings_allowed_html() {
    $allowed=wp_kses_allowed_html('post');
    $common=array('id'=>true,'class'=>true,'style'=>true,'title'=>true,'hidden'=>true,'aria-*'=>true,'data-*'=>true,'role'=>true);
    foreach (array(
        'form'=>array('method'=>true,'enctype'=>true,'action'=>true,'autocomplete'=>true),
        'fieldset'=>array('disabled'=>true),
        'input'=>array('type'=>true,'name'=>true,'value'=>true,'checked'=>true,'disabled'=>true,'readonly'=>true,'required'=>true,'accept'=>true,'min'=>true,'max'=>true,'step'=>true,'maxlength'=>true,'size'=>true,'placeholder'=>true,'autocomplete'=>true),
        'textarea'=>array('name'=>true,'rows'=>true,'cols'=>true,'disabled'=>true,'readonly'=>true,'maxlength'=>true,'placeholder'=>true,'required'=>true,'type'=>true),
        'select'=>array('name'=>true,'disabled'=>true,'multiple'=>true,'required'=>true,'autocomplete'=>true),
        'option'=>array('value'=>true,'selected'=>true,'disabled'=>true),
        'button'=>array('name'=>true,'type'=>true,'value'=>true,'disabled'=>true),
        'label'=>array('for'=>true),
        'details'=>array('open'=>true),
        'summary'=>array()
    ) as $tag=>$attributes) $allowed[$tag]=array_merge(isset($allowed[$tag])?$allowed[$tag]:array(),$common,$attributes);
    // Explicit attributes also support WordPress versions before wildcard data attributes were allowed.
    foreach (array('div'=>array('data-avir-tooltip'), 'p'=>array('aria-live','role'), 'img'=>array('hidden','data-path'), 'form'=>array('data-save-message','data-batch-message','data-reset-message'), 'button'=>array('data-url','data-nonce','data-loading','data-ready','data-stale','data-error')) as $tag=>$attributes) {
        if (isset($allowed[$tag])) foreach ($attributes as $attribute) $allowed[$tag][$attribute]=true;
    }
    return $allowed;
}
?>