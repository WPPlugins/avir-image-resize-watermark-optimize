<?php
if (!defined('ABSPATH')) exit('EX06142370043');

################################################
# FORM ELEMENTS BLOCKS
################################################
function avir_rnw_form_elements_blocks($input) {
	
	$blocks_arr=array(
		array(
			  'block_title'=>AVIR_RNW_FORM_BLK_RESIZING, 'table_id'=>'resize_block',
			  'block_el'=>'resize_enable,resize_max_width,resize_max_height',
		),
		array(
			  'block_title'=>AVIR_RNW_FORM_BLK_WATERMRK, 'table_id'=>'watermark_block',
			  'block_el'=>'watermark_enable,watermark_mode,watermark_file,watermark_text_settings,watermark_position,watermark_percentage,
							watermark_upscale,watermark_margin,watermark_transparency,watermark_preview',
		),
		array(
			  'block_title'=>AVIR_RNW_FORM_BLK_METATAGS, 'table_id'=>'data_meta_tags',
			  'block_el'=>'normalize_image_filenames,rnw_filename_keep_case,title_from_filename,alt_from_filename,metadata_case,metadata_strip_video_suffix,alt_exact_affixes,alt_attr_prefix,alt_attr_suffix',
		),
		array(
			  'block_title'=>AVIR_RNW_FORM_BLK_IMGPROCE, 'table_id'=>'image_processing',
			  'block_el'=>'rnw_keep_originals,proc_img_quality,proc_rsz_ignore_str,proc_wtm_ignore_str,remove_ign_str_alt,
			  				proc_minmax_size,proc_sizes_to_proccess,proc_interlace_enable,proc_batch_img_numbers',
		),
		array(
			  'block_title'=>AVIR_RNW_FORM_BLK_FEATURES, 'table_id'=>'data_features_tags',
			  'block_el'=>'features_enable,features_show_media_ids,features_image_lightbox,features_image_lb_classes,
							features_dyn_image_sizes,rnw_editor_tools,features_dis_right_click,features_bottom_block_note',
		),
		array(
			  'block_title'=>AVIR_RNW_FORM_BLK_TWEAKSOP, 'table_id'=>'data_img_size_tags',
			  'block_el'=>'tweaks_enable,tweaks_clear_float_tags,tweaks_pad_numbul_lists,tweaks_rem_edit_captns,
			  				tweaks_rem_post_captns,tweaks_content_clearance,features_bottom_block_note',
		),
		array(
			  'block_title'=>AVIR_RNW_FORM_BLK_SYS_OPTN, 'table_id'=>'sys_options',
			  'block_el'=>'config_transfer,reset_to_defaults',
		),
	);
	
	return $blocks_arr;
	
}
################################################
# CREATE FORM ELEMENTS
################################################
function avir_rnw_form_elements($return) {
	
	$a=AVIR_RNW_PR;
	$c='avir_rnw_ucfirst';
	$elem_specs=array(
		// Rezize block
		($b='resize_enable')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'',
			'va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'','en'=>'enabler',
			'lb'=>$c(AVIR_RNW_SET_RESIZE_ENABLE),'nt'=>$c(AVIR_RNW_CMT_RESIZE_ENABLE),'in'=>$c(avir_rnw_ucfirst(AVIR_RNW_ETT_RESIZE_ENABLE))),
		($b='resize_max_width')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'text','cl'=>'small-text','ml'=>4,
			'va'=>esc_attr(avir_rnw_get_set_option(array('oID'=>$a.$b))),'pr'=>'','sf'=>' '.AVIR_RNW_SIZE_PX_SFX,
			'lb'=>$c(AVIR_RNW_SET_MAXIMUM_WIDTH),'nt'=>$c(AVIR_RNW_CMT_MAXIMUM_WIDTH),'sd'=>'_min_num,_max_num,_default_val'),
		($b='resize_max_height')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'text','cl'=>'small-text','ml'=>4,
			'va'=>esc_attr(avir_rnw_get_set_option(array('oID'=>$a.$b))),'pr'=>'','sf'=>' '.AVIR_RNW_SIZE_PX_SFX,
			'lb'=>$c(AVIR_RNW_SET_MAXIMUM_HEIGHT),'nt'=>$c(AVIR_RNW_CMT_MAXIMUM_HEIGHT),'sd'=>'_min_num,_max_num,_default_val'),
		
		// Watermark block
		($b='watermark_enable')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'','va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),
			'pr'=>'','sf'=>'','en'=>'enabler',
			'lb'=>$c(AVIR_RNW_SET_WATERM_ENABLE),'nt'=>$c(AVIR_RNW_CMT_WATERM_ENABLE),'in'=>$c(avir_rnw_ucfirst(AVIR_RNW_ETT_WATERM_ENABLE))),
		($b='watermark_position')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'select','cl'=>'','pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_WATERM_POSITN),'nt'=>$c(AVIR_RNW_CMT_WATERM_POSITN),
			'sl'=>avir_rnw_get_set_option(array('oID'=>$a.$b)),
			'op'=>array(
				array('va'=>'DF','atY'=>'selected', 'atN'=>'disabled="disabled"',	'lb'=>$c(AVIR_RNW_WP_OPT_POS_SELECT)),
				array('va'=>'TL','atY'=>'selected',	'atN'=>'',						'lb'=>$c(AVIR_RNW_WP_OPT_POS_TOPLFT)),
				array('va'=>'TR','atY'=>'selected',	'atN'=>'',						'lb'=>$c(AVIR_RNW_WP_OPT_POS_TOPRGH)),
				array('va'=>'CN','atY'=>'selected',	'atN'=>'',						'lb'=>$c(AVIR_RNW_WP_OPT_POS_CENTER)),
				array('va'=>'BL','atY'=>'selected',	'atN'=>'',						'lb'=>$c(AVIR_RNW_WP_OPT_POS_BOT_LFT)),
				array('va'=>'BR','atY'=>'selected',	'atN'=>'',						'lb'=>$c(AVIR_RNW_WP_OPT_POS_BOT_RGH)),
			),
		),
		($b='watermark_percentage')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'text','cl'=>'small-text number','ml'=>3,
			'va'=>esc_attr(avir_rnw_get_set_option(array('oID'=>$a.$b))),'sd'=>'_min_num,_max_num,_default_val','pr'=>'','sf'=>' %',
			'lb'=>$c(AVIR_RNW_SET_WATERM_SIZEPR),'nt'=>$c(AVIR_RNW_CMT_WATERM_SIZEPR)),
		($b='watermark_upscale')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'',
			'va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_WATERM_SZ_USC),'nt'=>$c(AVIR_RNW_CMT_WATERM_SZ_USC)),
		($b='watermark_margin')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'text','cl'=>'small-text number','ml'=>3,
			'va'=>esc_attr(avir_rnw_get_set_option(array('oID'=>$a.$b))),'sd'=>'_min_num,_max_num,_default_val','pr'=>'','sf'=>' %',
			'lb'=>$c(AVIR_RNW_SET_WATERM_POSMRG),'nt'=>$c(AVIR_RNW_CMT_WATERM_POSMRG)),
		($b='watermark_transparency')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'text','cl'=>'small-text number','ml'=>3,
			'va'=>esc_attr(avir_rnw_get_set_option(array('oID'=>$a.$b))),'sd'=>'_min_num,_max_num,_default_val','pr'=>'','sf'=>' %',
			'lb'=>$c(AVIR_RNW_SET_WATERM_TRANSP),'nt'=>$c(AVIR_RNW_CMT_WATERM_TRANSP)),
		($b='watermark_file')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'img_upload','cl'=>'avir-wtm-image','va'=>avir_rnw_get_set_option(array('oID'=>$a.$b)),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_WATERM_IMAGEF),'nt'=>$c(AVIR_RNW_CMT_WATERM_IMAGEF)),

		// Metadata block
        ($b='title_from_filename')=>array('id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'','va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'','lb'=>__('Generate image titles','avir-image-resize-watermark-optimize'),'nt'=>__('Create readable Media Library titles from new image filenames. Distinct custom titles are kept.','avir-image-resize-watermark-optimize')),
        ($b='metadata_case')=>array('id'=>$b,'nm'=>$b,'tp'=>'select','cl'=>'','pr'=>'','sf'=>'','lb'=>__('Metadata capitalization','avir-image-resize-watermark-optimize'),'nt'=>__('Applies to generated titles and alt text, independently of filename normalization.','avir-image-resize-watermark-optimize'),'sl'=>avir_rnw_get_set_option(array('oID'=>$a.$b)),'op'=>array(
            array('va'=>'preserve','atY'=>'selected','atN'=>'','lb'=>__('Preserve original capitalization','avir-image-resize-watermark-optimize')),
            array('va'=>'title','atY'=>'selected','atN'=>'','lb'=>__('Capitalize words','avir-image-resize-watermark-optimize')),
            array('va'=>'lower','atY'=>'selected','atN'=>'','lb'=>__('Lowercase','avir-image-resize-watermark-optimize')))),
        ($b='metadata_strip_video_suffix')=>array('id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'','va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'','lb'=>__('Remove video still suffixes','avir-image-resize-watermark-optimize'),'nt'=>__('Remove recognizable trailing video extensions, timecodes and still numbers from generated titles and ALT text. Other numbers and identifiers are preserved.','avir-image-resize-watermark-optimize')),
        ($b='alt_exact_affixes')=>array('id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'','va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'','lb'=>__('Use exact prefix and suffix spacing','avir-image-resize-watermark-optimize'),'nt'=>__('Off adds spaces automatically. Enable only when you need the original concatenation behavior.','avir-image-resize-watermark-optimize')),
        ($b='rnw_editor_tools')=>array('id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'','va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'','lb'=>__('AVIR editor tools','avir-image-resize-watermark-optimize'),'nt'=>__('Add an optional image tools icon to the Classic Editor and a clear-float block to the Block Editor. Existing editor plugins are not replaced.','avir-image-resize-watermark-optimize')),
        ($b='normalize_image_filenames')=>array(
            'id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'','va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),
            'pr'=>'','sf'=>'','lb'=>__('Normalize image filenames','avir-image-resize-watermark-optimize'),
            'nt'=>__('Clean repeated spaces, underscores, dashes and invisible characters in new image filenames. For example, Future  City.JPG becomes future-city.jpg. Other files and existing images are left alone.','avir-image-resize-watermark-optimize')),
        ($b='rnw_filename_keep_case')=>array('id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'','va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'','lb'=>__('Preserve filename capitalization','avir-image-resize-watermark-optimize'),'nt'=>__('Applies only when filename normalization is enabled. The extension remains lowercase. WordPress and other upload filters may still change the filename.','avir-image-resize-watermark-optimize')),
        ($b='tweaks_content_clearance')=>array(
            'id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'','va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),
            'pr'=>'','sf'=>'','lb'=>__('Clear floats at end of content','avir-image-resize-watermark-optimize'),
            'nt'=>__('Adds a clearing element after rendered post content. This independent setting does not require Enable tweaks. Test your theme before enabling it.','avir-image-resize-watermark-optimize')),
		($b='alt_from_filename')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'','va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),
			'pr'=>'','sf'=>'',
			'lb'=>__('Generate ALT text from filenames','avir-image-resize-watermark-optimize'),'nt'=>__('Fill empty alternative text using the original filename. Review the result in context.','avir-image-resize-watermark-optimize'),'in'=>$c(avir_rnw_ucfirst(AVIR_RNW_ETT_IMAGEM_ENALTF))),
		($b='alt_attr_prefix')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'text','cl'=>'text','ml'=>25,'sz'=>25,
			'va'=>esc_attr(avir_rnw_get_set_option(array('oID'=>$a.$b))),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_IMAGEM_ALTPRF),'nt'=>$c(AVIR_RNW_CMT_IMAGEM_ALTPRF),'sd'=>'_max_len'),
		($b='alt_attr_suffix')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'text','cl'=>'text','ml'=>25,'sz'=>25,
			'va'=>esc_attr(avir_rnw_get_set_option(array('oID'=>$a.$b))),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_IMAGEM_ALTSFX),'nt'=>$c(AVIR_RNW_CMT_IMAGEM_ALTSFX),'sd'=>'_max_len'),
		
		// Image processing
        ($b='rnw_keep_originals')=>array('id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'','va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'','lb'=>__('Retain original image files','avir-image-resize-watermark-optimize'),'nt'=>__('Store the primary image and existing JPEG/PNG sizes in private database storage before processing. Up to 8 MB total per attachment. Processing is skipped if backup fails. This increases database storage; maintain a separate site backup.','avir-image-resize-watermark-optimize')),
		($b='proc_img_quality')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'text','cl'=>'small-text number','ml'=>3,
			'va'=>esc_attr(avir_rnw_get_set_option(array('oID'=>$a.$b))),'sd'=>'_min_num,_max_num,_default_val','pr'=>'','sf'=>' %',
			'lb'=>$c(AVIR_RNW_SET_IMAGE_QUALITY),'nt'=>$c(AVIR_RNW_CMT_IMAGE_QUALITY)),
		($b='proc_rsz_ignore_str')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'text','cl'=>'text','cl'=>'large-text p100','ml'=>80,
			'pl'=>AVIR_RNW_CMT_PROC_IGN_PLH1,
			'va'=>esc_attr(avir_rnw_get_set_option(array('oID'=>$a.$b))),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_PROC_IGN_RFNM),'nt'=>$c(AVIR_RNW_CMT_PROC_IGN_RFNM),'sd'=>'_max_len'),
		($b='proc_wtm_ignore_str')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'text','cl'=>'large-text p100','ml'=>80,
			'pl'=>AVIR_RNW_CMT_PROC_IGN_PLH1,
			'va'=>esc_attr(avir_rnw_get_set_option(array('oID'=>$a.$b))),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_PROC_IGN_WFNM),'nt'=>$c(AVIR_RNW_CMT_PROC_IGN_RFNM),'sd'=>'_max_len'),
		($b='remove_ign_str_alt')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'','va'=>1,
			'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_REMIGNSTR_ALT),'nt'=>$c(AVIR_RNW_CMT_REMIGNSTR_ALT),'in'=>$c(avir_rnw_ucfirst(AVIR_RNW_ETT_REMIGNSTR_ALT))),
		($b='proc_minmax_size')=>array( // Combo inputs
			'id'=>$b,'tp'=>'combo_elem',
			'lb'=>$c(AVIR_RNW_SET_PROC_MIN_IMGT),'nt'=>$c(AVIR_RNW_CMT_PROC_MIN_IMGT),'sd'=>'',
			'sr'=>array(
					$b='proc_min_size'=>array(
						'sr'=>1,'id'=>$b,'nm'=>$b,'tp'=>'text','cl'=>'small-text number','ml'=>4,
						'va'=>esc_attr(avir_rnw_get_set_option(array('oID'=>$a.$b))),'pr'=>'<b>'.$c(AVIR_RNW_W_MINIMUM).'</b> ','sf'=>' px',
						'lb'=>$c(AVIR_RNW_SET_PROC_MIN_IMGT),'nt'=>'','sd'=>'_min_num'
					),
					$b='proc_max_size'=>array(
						'sr'=>1,'id'=>$b,'nm'=>$b,'tp'=>'text','cl'=>'small-text number','ml'=>4,
						'va'=>esc_attr(avir_rnw_get_set_option(array('oID'=>$a.$b))),'pr'=>'<b>'.$c(AVIR_RNW_W_MAXIMUM).'</b> ','sf'=>' px',
						'lb'=>$c(AVIR_RNW_SET_PROC_MAX_IMGZ),'nt'=>'','sd'=>'_max_num'
					)
				)
			),
		($b='proc_sizes_to_proccess')=>array( 
			'id'=>$b,'nm'=>$b,'tp'=>'textarea','rw'=>3,'cl'=>'large-text p100',
			'pl'=>"all ".AVIR_RNW_W_OR." ".implode(',',AVIR_RNW_IR_DEF_IMG_ST)." ...",
			'va'=>esc_attr(avir_rnw_get_set_option(array('oID'=>$a.$b))),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_PRC_IMG_SIZES),'sd'=>'_min_len,_max_len',
			'nt'=>str_replace('%IMG_SIZES%',implode(', ',avir_rnw_get_all_wp_image_size_tags(array('mode'=>1))),$c(AVIR_RNW_CMT_PRC_IMG_SIZES)),
			'ch'=>avir_rnw_alert_stored_img_size_token(avir_rnw_ucfirst(AVIR_RNW_A_WRONG_IMGTOKEN_VL))),
		($b='proc_interlace_enable')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'','va'=>1,
			'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_IMAGE_INTERLA),'nt'=>$c(AVIR_RNW_CMT_IMAGE_INTERLA)),
		($b='proc_batch_img_numbers')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'text','cl'=>'large-text p90',
			'va'=>esc_attr(avir_rnw_get_set_option(array('oID'=>$a.$b))),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_PROCESS_IMGID),'nt'=>$c(AVIR_RNW_CMT_PROCESS_IMGID),'sd'=>'_max_ids','pl'=>"198,246,8918",
			'ib'=>$c(avir_rnw_ucfirst(AVIR_RNW_ETT_PROCESS_IMGID))),
		
		// Features
		($b='features_enable')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'',
			'va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'','en'=>'enabler',
			'lb'=>$c(AVIR_RNW_SET_FTR_SCL_ENABLE),'nt'=>$c(AVIR_RNW_CMT_FTR_SCL_ENABLE)),
		($b='features_show_media_ids')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'','va'=>1,
			'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_IMG_IDS_LIBLI),'nt'=>__('Show attachment IDs, image dimensions and URLs in Media Library List view. This option works independently of Enable features.','avir-image-resize-watermark-optimize')),
		($b='features_image_lightbox')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'',
			'va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_IMG_LTB_ENABLE),'nt'=>$c(AVIR_RNW_CMT_CMT_LTB_ENABLE)),
		($b='features_image_lb_classes')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'text','cl'=>'large-text p90','ml'=>80,//'sz'=>80,
			'va'=>esc_attr(avir_rnw_get_set_option(array('oID'=>$a.$b))),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_IMG_LT_CLASSES),'nt'=>$c(AVIR_RNW_CMT_IMG_LT_CLASSES),'sd'=>'_max_len'),
		($b='features_dyn_image_sizes')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'',
			'va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_CUSTOM_IMG_CL),'in'=>$c(avir_rnw_ucfirst(AVIR_RNW_ETT_CUSTOM_IMG_CL)),
			'wa'=>array(avir_rnw_is_gutenberg_active(),avir_rnw_ucfirst(AVIR_RNW_A_RESP_IM_BLOCK_EDT)),
			'nt'=>array($c(AVIR_RNW_CMT_CUSTOM_IMG_CL),array('%CSS_LOCATION_DIR%'=>AVIR_RNW_PLUGIN_INSTALL_DIR.AVIR_RNW_FILEPATH_CSSM_FRT))),
		($b='features_dis_right_click')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'',
			'va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_DIS_BR_RIGHTC),'nt'=>$c(AVIR_RNW_CMT_DIS_BR_RIGHTC)),
		($b='features_bottom_block_note')=>array('id'=>$b, 'nt'=>$c(AVIR_RNW_A_FEATURE_UPD_CACHE),'nc'=>'avir-comments-attn'),
		

		// Tweaks
		($b='tweaks_enable')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'',
			'va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'','en'=>'enabler',
			'lb'=>$c(AVIR_RNW_SET_IMG_SCL_ENABLE),'nt'=>$c(AVIR_RNW_CMT_IMG_SCL_ENABLE)),
		($b='tweaks_clear_float_tags')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'text','cl'=>'text','ml'=>14,'sz'=>14, 'pl'=>"h1,h2,h3,h4",
			'va'=>esc_attr(avir_rnw_get_set_option(array('oID'=>$a.$b))),'pr'=>'','sf'=>'','in'=>$c(avir_rnw_ucfirst(AVIR_RNW_ETT_CLEAR_HTAG_FL)),
			'lb'=>$c(AVIR_RNW_SET_CLEAR_HTAG_FL),'nt'=>$c(AVIR_RNW_CMT_CLEAR_HTAG_FL),'sd'=>'_max_len'),
		($b='tweaks_pad_numbul_lists')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'',
			'va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_ADJ_ORDLIST_WRP),'nt'=>$c(AVIR_RNW_CMT_ADJ_ORDLIST_WRP)),
		($b='tweaks_rem_edit_captns')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'',
			'va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_IMG_REME_CAPT),'nt'=>$c(AVIR_RNW_CMT_IMG_REME_CAPT),
			'wa'=>array(avir_rnw_is_gutenberg_active(),avir_rnw_ucfirst(AVIR_RNW_A_RESP_IM_BLOCK_EDT))),
		($b='tweaks_rem_post_captns')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'',
			'va'=>1,'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_IMG_REMV_CAPT),'nt'=>$c(AVIR_RNW_CMT_IMG_REMV_CAPT)),
		($b='features_bottom_block_note')=>array('id'=>$b, 'nt'=>$c(AVIR_RNW_A_FEATURE_UPD_CACHE),'nc'=>'avir-comments-attn'),

		// Resetting settings
		($b='reset_to_defaults')=>array(
			'id'=>$b,'nm'=>$b,'tp'=>'checkbox','cl'=>'','va'=>1,
			'at'=>trim(checked('1',avir_rnw_get_set_option(array('oID'=>$a.$b)),false)),'pr'=>'','sf'=>'',
			'lb'=>$c(AVIR_RNW_SET_RESET_OPT_DF),'nt'=>$c(AVIR_RNW_CMT_RESET_OPT_DF)),
	);

	$elem_html=array();
	foreach ($elem_specs as $e) {
		$attr=''; $exp_tt_iconB=''; $exp_tt_iconA=''; 
		
		if (isset($e['tp']) and $b=$e['tp'] and $b=='combo_elem') $comb_row=$b; else $comb_row='';
		if (isset($e['sr']) and $b=$e['sr']) $same_row =$b; else $same_row='';
		if (isset($e['ml']) and $b=$e['ml']) $attr .=' maxlength="'.$b.'"';
		if (isset($e['sz']) and $b=$e['sz']) $attr .=' size="'.$b.'"';
		if (isset($e['pl']) and $b=$e['pl']) $attr .=' placeholder="'.$b.'"';
		
		if (isset($e['en'])) {
			$elem_html[$e['id']]['enabler_checkbox']=$e['en'];
		}
		$exp_tt_elid='exp_tt_id_'.$e['id'];	$exp_tt_iconB=''; $exp_tt_iconA=''; $exp_tt_instruct=''; 
		// Additional instructions expandable
		if (isset($e['in']) or isset($e['ib'])) {
			$aeTT='<div class="avir-exp-tt-icon-cont" data-avir-tooltip="'.esc_attr($exp_tt_elid).'">'.avir_rnw_img_icons('exp_tt_ico_arr').'</div>';
			$beTT='<div id="'.$exp_tt_elid.'" class="avir-exp-tt-icon-text">%INS%</div>';
			if (isset($e['ib'])) { $ins=$e['ib']; $exp_tt_iconB=$aeTT; $exp_tt_instruct=$beTT; }
			if (isset($e['in'])) { $ins=$e['in']; $exp_tt_iconA=$aeTT; $exp_tt_instruct=$beTT; }
			$exp_tt_instruct=str_replace('%INS%',$ins,$exp_tt_instruct);
		}
		// Input line note
		$wa=''; $disable_input=NULL;
		if (isset($e['wa']) and $r=$e['wa'] and is_array($r) and $r[0]) {
			$wa='<div class="avir-form-input-note">'.$r[1].'</div>';
			if ($e['tp']=='checkbox') {
				$e['at']='';
				$disable_input=' disabled';
			}
		}
		
		// Label
		if ($comb_row or isset($e['lb'])) {
			$elem_html[$e['id']]['label']='<div class="avir_frm_labels_div"><label class="'.AVIR_RNW_PR.'labels" for="'.$e['id'].'">'.$e['lb'].'</label></div>';
		}
		// Add expandable instruction note before the input element
		$elem_html[$e['id']]['input']=$exp_tt_iconB;
		
		// Checkbox
		if (isset($e['tp']) and $e['tp']=='checkbox') {
			$elem_html[$e['id']]['input'] .=$e['pr'].'<input type="'.$e['tp'].'" id="'.$e['id'].'" name="'.$e['id'].'" value="'.$e['va'].'" '.$e['at'].$disable_input.'>'.$e['sf'];
		}
		// Text
		if ($comb_row or (isset($e['tp']) and $e['tp']=='text')) {
			$v='';
			if (!$comb_row) {
				$v .=$e['pr'].'<input id="'.$e['id'].'" name="'.$e['nm'].'" class="'.$e['cl'].'" type="'.$e['tp'].'" value="'.$e['va'].'"'.$attr.'>'.$e['sf'];
			}
			if (isset($e['sr']) and $arr=$e['sr'] and is_array($arr)) {
				foreach ($arr as $s) {
					$v .='<div class="avir-copt-il avir-copt-ws"><div class="avir-copt-nm">'.$s['pr'].'</div><input id="'.$s['id'].'" name="'.$s['nm'].'" class="'.$s['cl'].'" type="'.$s['tp'].'" value="'.$s['va'].'"'.$attr.'>'.$s['sf'].'</div>';
				}
			}
			$elem_html[$e['id']]['input'] .=$v;
		}
		// Textarea
		if ($comb_row or (isset($e['tp']) and $e['tp']=='textarea')) {
			$v='';
			if (!$comb_row) {
				$v .=$e['pr'].'<textarea id="'.$e['id'].'" name="'.$e['nm'].'" class="'.$e['cl'].'" rows="'.$e['rw'].'" type="'.$e['tp'].'"'.$attr.'>'.$e['va'].'</textarea>'.$e['sf'];
			}
			$elem_html[$e['id']]['input'] .=$v;
		}
		// Select
		if (isset($e['tp']) and $e['tp']=='select') {
			$elem_html[$e['id']]['input'] .="\n".$e['pr'].'<select id="'.$e['id'].'" name="'.$e['nm'].'" autocomplete="off">';
			foreach ($e['op'] as $op) {
				if ($e['sl']===$op['va'] and $op['atY']) 		$s=' '.$op['atY']; 
				elseif ($e['sl']!==$op['va'] and $op['atN']) 	$s=' '.$op['atN']; 
				else $s='';
				$elem_html[$e['id']]['input'] .="\n\t".'<option value="'.$op['va'].'"'.$s.'>'.$op['lb'].'</option>';
			}
			$elem_html[$e['id']]['input'] .="\n".'</select>'.$e['sf'];
		}
		// Image upload
		if (isset($e['tp']) and $e['tp']=='img_upload') {
			$input=$e['pr'].'<div class="'.$e['cl'].'">';
			$d=($a.$e['id']);
			if (get_option($d)) {
				$wim=get_option($d);
				$input .='<img src="'.esc_url($wim['url']).'" class="avir-wtm-image" id="avir-wtm-image" data-path="'.esc_attr($wim['file']).'"/>';
			}
			$input .='<a class="delete"><img src="'.esc_url(AVIR_RNW_PLUGIN_URLIMAGES.'ui/delete_wm_image-120x120.png').'" class="avir-wtm-delete-btn" alt=""/></a></div>'.$e['sf'];
			$input .='<input type="file" id="add-img" name="wm_img" accept="image/png,image/jpeg,.png,.jpg,.jpeg"/>
			<label id="add-img-label" for="add-img">Select a File</label>
			<input type="hidden" id="delete-wtm" name="wtm_image_oper" value="keep_existing"/>';
			$elem_html[$e['id']]['input'] .=$input;
		}
		// Alert/check message below input
		$check_alert='';
		if (isset($e['ch']) and $ch=$e['ch']) {
			if (is_array($ch)) {
				$check_alert=$ch[0];
				foreach ($ch[1] as $k=>$v) {
					$check_alert=str_replace($k,$v,$check_alert);
				}
			} else {
				$check_alert=$ch;
			}
			$check_alert='<div class="avir-comments">'.$check_alert.'</div>';
		}
		$elem_html[$e['id']]['check_alert']=$check_alert ? $check_alert : '';
		
		// Note
		if ($comb_row or isset($e['nt'])) {
			$note='';
			if (is_array($e['nt'])) {
				$note=$e['nt'][0];
				foreach ($e['nt'][1] as $k=>$v) {
					$note=str_replace($k,$v,$note);
				}
			} else {
				$note=$e['nt'];
			}
			if (isset($e['sr']) and $arr=$e['sr'] and is_array($arr)) {
				$noteB='';
				foreach ($arr as $s) {
					if (is_array($s['nt'])) {
						$noteB=$s['nt'][0];
						foreach ($s['nt'][1] as $k=>$v) {
							$noteB=str_replace($k,$v,$note);
						}
					} else {
						$noteB=$s['nt'];
					}
					if ($noteB) $note .=$noteB;
				}
			}
			// Data entry limits
			$show_limits=''; $br=''; 
			if ($comb_row or (isset($e['sd']) and $stypes=$e['sd'] and $arr=explode(',',$stypes))) {
				$r=avir_rnw_settings_defaults(0); $defaults=$r['defaults'];
				// Show limits for single element in a table row
				foreach ($arr as $v) {
					$prf='';
					if ($v=='_default_val') { $v=''; 	$prf=AVIR_RNW_W_DEFAULT; }
					elseif ($v=='_min_num')				$prf=AVIR_RNW_W_MINIMUM_NUM;
					elseif ($v=='_max_num')				$prf=AVIR_RNW_W_MAXIMUM_NUM;
					elseif ($v=='_min_len')				$prf=AVIR_RNW_W_MINIMUM_LEN;
					elseif ($v=='_max_len')				$prf=AVIR_RNW_W_MAXIMUM_LEN;
					elseif ($v=='_min_ids')				$prf=AVIR_RNW_W_MINIMUM_NID;
					elseif ($v=='_max_ids')				$prf=AVIR_RNW_W_MAXIMUM_NID;
					if ($prf) {
						$show_limits .=$br.'<b>'.avir_rnw_ucfirst($prf).':</b> '.$defaults[AVIR_RNW_PR.$e['id'].$v].'';
						$br=', ';
					}
				}
				// Show limits for multiple elements in a table row
				if (isset($e['sr']) and $arr=$e['sr'] and is_array($arr)) {
					foreach ($arr as $s) {
						if (isset($s['sd']) and $stypes=$s['sd'] and $arr=explode(',',$stypes)) {
							foreach ($arr as $v) {
								$prf='';
								if ($v=='_default_val') { $v=''; 	$prf=AVIR_RNW_W_DEFAULT; }
								elseif ($v=='_min_num')				$prf=AVIR_RNW_W_MINIMUM_NUM;
								elseif ($v=='_max_num')				$prf=AVIR_RNW_W_MAXIMUM_NUM;
								elseif ($v=='_min_len')				$prf=AVIR_RNW_W_MINIMUM_LEN;
								elseif ($v=='_max_len')				$prf=AVIR_RNW_W_MAXIMUM_LEN;
								elseif ($v=='_min_ids')				$prf=AVIR_RNW_W_MINIMUM_NID;
								elseif ($v=='_max_ids')				$prf=AVIR_RNW_W_MAXIMUM_NID;
								if ($prf) {
									$show_limits .=$br.'<b>'.avir_rnw_ucfirst($prf).':</b> '.$defaults[AVIR_RNW_PR.$s['id'].$v].'';
									$br=', ';
								}
							}
						}
					}
				}
				if ($show_limits) $show_limits='<div class="avir-copt-il avir_val_limits"> ('.$show_limits.') </div>';
			}
			if ($elem_html[$e['id']]['input']) $elem_html[$e['id']]['input'] .=$show_limits; else $note .=$show_limits;
			
			if ($exp_tt_instruct) $note .=' '.avir_rnw_ucfirst(AVIR_RNW_S_CNI);
			$note=trim($note);
			
			if (isset($e['nc']) and $v=$e['nc']) $class=$v; else $class='avir-comments';
			
			$elem_html[$e['id']]['notes']=$exp_tt_iconA.$wa.'<div class="'.$class.'">'.$note.'</div>';
		}
		// Expandable tip
		if ($exp_tt_instruct) {
			$elem_html[$e['id']]['notes'] .=$exp_tt_instruct;
		}
	}
	$output=array();
	$output['elem_specs']=$elem_specs;
	$output['elem_html']=array_merge($elem_html,avir_rnw_text_form_rows());
	if (isset($return)) return $output[$return]; else return $output;
	return $return;
}


################################################
# DEFINE FORM VALUES PARSING AND SANITIZING
################################################
function avir_rnw_validate_form_submission($post,$files) {
	// Conditions
	$post_vars=array(
		// Resizing
		array('id'=>'resize_enable','fn_check'=>"isset",'fn_proc'=>'absint', // intval
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_RESIZE_ENABLE),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
		array('id'=>'resize_max_width','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>mb_strtoupper(AVIR_RNW_SET_MAXIMUM_WIDTH),'warn_parse'=>'absint'),
		array('id'=>'resize_max_height','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>mb_strtoupper(AVIR_RNW_SET_MAXIMUM_HEIGHT),'warn_parse'=>'absint'),
		
		// Watermarking
		array('id'=>'watermark_enable','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_WATERM_ENABLE),'warn_parse'=>'avir_rnw_lang_parse_checkbox',
					'assoc_val_req'=>'watermark_enable|string|===|1 %%AND%% $_FILES|array|wm_img#error|!empty|watermark_file
									%%AND%% get_option|watermark_file|empty %%AND%% $_POST|array|wtm_image_oper|===|delete' ,
					'assoc_val_err'=>'watermark_file'),
		array('id'=>'watermark_file','fn_check'=>"keepIfEmpty",'fn_proc'=>'sanitize_text_field',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_WATERM_IMAGEF),'warn_parse'=>''),
		array('id'=>'watermark_position','fn_check'=>"!empty",'fn_proc'=>'sanitize_text_field',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_WATERM_POSITN),'warn_parse'=>'avir_rnw_lang_parse_pos_setting'),
		array('id'=>'watermark_percentage','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_WATERM_SIZEPR),'warn_parse'=>'avir_rnw_lang_parse_percentage'),
		array('id'=>'watermark_upscale','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_WATERM_SZ_USC),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
		array('id'=>'watermark_margin','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_WATERM_POSMRG),'warn_parse'=>'avir_rnw_lang_parse_percentage'),
		array('id'=>'watermark_transparency','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_WATERM_TRANSP),'warn_parse'=>'avir_rnw_lang_parse_percentage'),
		
		// Image ALTS
        array('id'=>'title_from_filename','fn_check'=>'isset','fn_proc'=>'absint','warn_title'=>__('Generate image titles','avir-image-resize-watermark-optimize'),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
        array('id'=>'metadata_case','fn_check'=>'isset','fn_proc'=>'sanitize_key','warn_title'=>__('Metadata capitalization','avir-image-resize-watermark-optimize'),'warn_parse'=>'trim'),
        array('id'=>'metadata_strip_video_suffix','fn_check'=>'isset','fn_proc'=>'absint','warn_title'=>__('Remove video still suffixes','avir-image-resize-watermark-optimize'),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
        array('id'=>'alt_exact_affixes','fn_check'=>'isset','fn_proc'=>'absint','warn_title'=>__('Use exact prefix and suffix spacing','avir-image-resize-watermark-optimize'),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
        array('id'=>'rnw_editor_tools','fn_check'=>'isset','fn_proc'=>'absint','warn_title'=>__('AVIR editor tools','avir-image-resize-watermark-optimize'),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
        array('id'=>'rnw_filename_keep_case','fn_check'=>'isset','fn_proc'=>'absint','warn_title'=>__('Preserve filename capitalization','avir-image-resize-watermark-optimize'),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
        array('id'=>'normalize_image_filenames','fn_check'=>'isset','fn_proc'=>'absint','warn_title'=>__('Normalize image filenames','avir-image-resize-watermark-optimize'),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
        array('id'=>'tweaks_content_clearance','fn_check'=>'isset','fn_proc'=>'absint','warn_title'=>__('Clear floats at end of content','avir-image-resize-watermark-optimize'),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
		array('id'=>'alt_from_filename','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_IMAGEM_ENALTF),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
		array('id'=>'alt_attr_prefix','fn_check'=>'updateIfEmpty',
			  		'fn_proc'=>'avir_rnw_tr_sp|sanitize_textarea_field|avir_rnw_tr_sp|avir_rnw_alphaOnly|show_not_allowed_diff',
					'stop_title'=>AVIR_RNW_SET_IMAGEM_ALTPRF,
					'stop_reqs'=>str_replace('\\','',
						str_replace('%SYMBOLS%',AVIR_RNW_VD_TRAILING_SPACE.' '.AVIR_RNW_W_AND.' '.AVIR_RNW_DEFAULT_GEN_TEXTSYMB,AVIR_RNW_VD_STRING_NAME)),
					'stop_diff'=>str_replace('%SYMBOLS%,',AVIR_RNW_DEFAULT_GEN_TEXTSYMB,AVIR_RNW_VD_STRING_NAME_NA),
					'warn_parse'=>'trim'),
		array('id'=>'alt_attr_suffix','fn_check'=>'updateIfEmpty',
			  		'fn_proc'=>'avir_rnw_ld_sp|sanitize_textarea_field|avir_rnw_ld_sp|avir_rnw_alphaOnly|show_not_allowed_diff',
					'stop_title'=>AVIR_RNW_SET_IMAGEM_ALTSFX,
					'stop_reqs'=>str_replace('\\','',
						str_replace('%SYMBOLS%',AVIR_RNW_VD_LEADING_SPACE.' '.AVIR_RNW_W_AND.' '.AVIR_RNW_DEFAULT_GEN_TEXTSYMB,AVIR_RNW_VD_STRING_NAME)),
					'stop_diff'=>str_replace('%SYMBOLS%,',AVIR_RNW_DEFAULT_GEN_TEXTSYMB,AVIR_RNW_VD_STRING_NAME_NA),
					'warn_parse'=>'trim'),
		
		// Image processing
        array('id'=>'rnw_keep_originals','fn_check'=>'isset','fn_proc'=>'absint','warn_title'=>__('Retain original image files','avir-image-resize-watermark-optimize'),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
		array('id'=>'proc_img_quality','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_IMAGE_QUALITY),'warn_parse'=>'avir_rnw_lang_parse_percentage'),
		
		array('id'=>'proc_rsz_ignore_str','fn_check'=>'isset',
					'fn_proc'=>'avir_rnw_html_sanitize_filename|show_not_allowed_diff|avir_rnw_strip_spaces_tabs_new_lines
								|avir_rnw_remove_empty_dup_str', 
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_PROC_IGN_RFNM),
					'warn_parse'=>'trim', 'parse_alert'=>avir_rnw_ucfirst(AVIR_RNW_A_OPT_HAD_INV_CHR),
					'stop_diff'=>str_replace('%SYMBOLS%,',AVIR_RNW_DEFAULT_GEN_TEXTSYMB,AVIR_RNW_VD_STRING_NAME_NA)),
		array('id'=>'proc_wtm_ignore_str','fn_check'=>'isset',
					'fn_proc'=>'avir_rnw_html_sanitize_filename|show_not_allowed_diff|avir_rnw_strip_spaces_tabs_new_lines
								|avir_rnw_remove_empty_dup_str', 
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_PROC_IGN_RFNM),
					'warn_parse'=>'trim', 'parse_alert'=>avir_rnw_ucfirst(AVIR_RNW_A_OPT_HAD_INV_CHR),
					'stop_diff'=>str_replace('%SYMBOLS%,',AVIR_RNW_DEFAULT_GEN_TEXTSYMB,AVIR_RNW_VD_STRING_NAME_NA)),
		array('id'=>'remove_ign_str_alt','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_REMIGNSTR_ALT),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
		
		array('id'=>'proc_min_size','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_PROC_MIN_IMGZ),'warn_parse'=>'absint'),
		array('id'=>'proc_max_size','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_PROC_MAX_IMGZ),'warn_parse'=>'absint'),
					// Set [show_not_allowed_diff] to show warnings of string manipulation only until its position. 
					// All other manipulation after [show_not_allowed_diff] will be silent except string len, min/max values, etc/
		array('id'=>'proc_sizes_to_proccess','fn_check'=>'isset',
					'fn_proc'=>'mb_strtolower|avir_rnw_sanitize_img_token_list|show_not_allowed_diff
								|avir_rnw_remove_empty_dup_str|sanitize_textarea_field|avir_rnw_strip_spaces_tabs_new_lines', 
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_PRC_IMG_SIZES),
					'warn_parse'=>'trim', 'parse_alert'=>avir_rnw_ucfirst(AVIR_RNW_A_OPT_HAD_INV_CHR),
					'stop_diff'=>str_replace('%SYMBOLS%,',AVIR_RNW_DEFAULT_GEN_TEXTSYMB,AVIR_RNW_VD_STRING_NAME_NA)),
		array('id'=>'proc_interlace_enable','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_IMAGE_INTERLA),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
		array('id'=>'proc_batch_img_numbers','fn_check'=>'updateIfEmpty',
			  		'fn_proc'=>'sanitize_textarea_field|avir_rnw_allow_digit_commas|show_not_allowed_diff',
					'stop_title'=>AVIR_RNW_SET_PROCESS_IMGID,
					'stop_reqs'=>str_replace('\\','',str_replace('%SYMBOLS%',AVIR_RNW_DEFAULT_GEN_TEXTSYMB,AVIR_RNW_VD_STRING_NAME)),
					'stop_diff'=>str_replace('%SYMBOLS%,',AVIR_RNW_DEFAULT_GEN_TEXTSYMB,AVIR_RNW_VD_STRING_NAME_NA),
					'warn_parse'=>'trim'),
		
		// Features
		array('id'=>'features_enable','fn_check'=>"isset",'fn_proc'=>'absint', // intval
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_FTR_SCL_ENABLE),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
		array('id'=>'features_show_media_ids','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_IMG_IDS_LIBLI),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
		array('id'=>'features_image_lightbox','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_IMG_SCL_ENABLE),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
		array('id'=>'features_image_lb_classes','fn_check'=>'updateIfEmpty',
			  		'fn_proc'=>'sanitize_textarea_field|avir_rnw_html_class_and_token_values_list|show_not_allowed_diff
								|avir_rnw_strip_spaces_tabs_new_lines',
					'stop_title'=>AVIR_RNW_SET_IMG_LT_CLASSES,'stop_reqs'=>AVIR_RNW_VD_CLASS_NAME,'stop_diff'=>AVIR_RNW_VD_CLASS_NAME_NA,
					'warn_parse'=>'trim'),
		array('id'=>'features_dyn_image_sizes','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_CUSTOM_IMG_CL),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
		array('id'=>'features_dis_right_click','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_DIS_BR_RIGHTC),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
		array('id'=>'features_bottom_block_note'),
		
		// Tweaks
		array('id'=>'tweaks_enable','fn_check'=>"isset",'fn_proc'=>'absint', // intval
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_IMG_SCL_ENABLE),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
		array('id'=>'tweaks_clear_float_tags','fn_check'=>'updateIfEmpty',
			  		'fn_proc'=>'sanitize_textarea_field|mb_strtolower|avir_rnw_validate_clear_float_tags#h1,h2,h3,h4|
								show_not_allowed_diff|avir_rnw_remove_empty_dup_str',
					'stop_title'=>AVIR_RNW_SET_CLEAR_HTAG_FL,
					'stop_reqs'=>str_replace('%ALLOWED%','h1,h2,h3,h4',avir_rnw_ucfirst(AVIR_RNW_VD_INPUT_ALLOWED)),
					'stop_diff'=>str_replace('%SYMBOLS%,',AVIR_RNW_DEFAULT_GEN_TEXTSYMB,AVIR_RNW_VD_STRING_NAME_NA),
					'warn_parse'=>'trim'),
		array('id'=>'tweaks_pad_numbul_lists','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_ADJ_ORDLIST_WRP),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
		array('id'=>'tweaks_rem_edit_captns','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_IMG_REME_CAPT),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
		array('id'=>'tweaks_rem_post_captns','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_IMG_REMV_CAPT),'warn_parse'=>'avir_rnw_lang_parse_checkbox'),
		array('id'=>'features_bottom_block_note'),
		
		// Maintenance
		array('id'=>'reset_to_defaults','fn_check'=>"isset",'fn_proc'=>'absint',
					'warn_title'=>avir_rnw_ucfirst(AVIR_RNW_SET_RESET_OPT_DF),'warn_parse'=>'avir_rnw_lang_parse_checkbox')
	);
	
	// Validation
	$r=avir_rnw_settings_defaults(0); $defaults=$r['defaults'];
	$prf=AVIR_RNW_PR;
	$form_warnings=array(); $form_stops=array(); $form_highlight=array(); $update_arr=array(); $form_err_input_ids=array();
	$fs=0; //$ignoreErrAfterDiff=0;
	$val_silent_set=NULL; 
	foreach ($post_vars as $var) {
		$val_set=NULL; $val_length=NULL; $val_diff=NULL; $val_type=NULL; $val_1=NULL; $val_2=NULL; $val_3=NULL; //$parse_val=$val;
		if (isset($var['id'])) 				$id=$var['id']; 		else 	$id=NULL;
		if (isset($var['fn_check'])) 		$fc=$var['fn_check'];	else	$fc=NULL;
		if (isset($var['fn_proc'])) 		$fp=$var['fn_proc'];	else 	$fp=NULL;
		if (isset($var['warn_parse'])) 		$pf=$var['warn_parse']; else 	$pf=NULL;
		if (isset($var['assoc_val_req'])) 	$req_cond_or=avir_rnw_list_to_array($var['assoc_val_req'],','); 	else $req_cond_or=array();
		if (isset($var['assoc_val_err'])) 	$req_highlight=avir_rnw_list_to_array($var['assoc_val_err'],','); 	else $req_highlight=array();

		$val=NULL;
		if (isset($post[$id])) {
			$val=avir_rnw_replace_multi_spaces(is_string($post[$id]) ? wp_unslash($post[$id]) : ''); // Sanitized at function lev via adv methods. Cannot use WP func due to limits
			$val_raw=avir_rnw_replace_multi_spaces($val);
			$val_initial=avir_rnw_alphaOnly($val);
			
			// Catch string differences and 
			if ($fp) {
				$e=avir_rnw_list_to_array($fp,'|');
				$e=avir_rnw_trim_whitespace_array_values($e);
				foreach ($e as $func) {
					$fa='';
					$e=avir_rnw_list_to_array($func,'#');  $func=$e[0];
					if (isset($e[1])) $fa=$e[1];
					if ($func!=='warning_check_input' and $func!=='show_not_allowed_diff') {
						if ($fa) $val=$func($val,$fa); else $val=$func($val);
					} else {
						if ($func==='show_not_allowed_diff') {
							$val_silent_set=1;
							if ($val_raw!=$val) {
								$val_raw=stripslashes($val_raw);
								$val_diff=avir_rnw_html_show_string_differences($val_raw,$val);
								if ($val_diff) $val_silent_set=0;
							}
						}
					}
				}
				if ($val_raw!=$val) $val_set=$val;
			}
		}

		$update_arr[$prf.$id]=NULL;
		$parse_alert=AVIR_RNW_A_OPT_WAS_OUT_OFR;
		$parse_stop=AVIR_RNW_A_OPT_WAS_NOT_UPD;
		if ($req_cond_or and array_filter($req_cond_or)) {
			$cnd=0;
			foreach ($req_cond_or as $rbc) { 
				$req_if_cond=avir_rnw_list_to_array($rbc,'%%AND%%');
				$req_if_cond_count=count($req_if_cond);
				if ($req_if_cond_count>1) $operator='and'; else $operator;
				
				$match=0;
				foreach ($req_if_cond as $cond) {
					$cond=avir_rnw_list_to_array($cond,'|');
					if ($cond[0]===$id and $cond[1]==='string' and $cond[2]==='===' and $val==$cond[3]) $match++;
					
					if ($cond[1]==='array') {
						if ($cond[0]==='$_FILES' and is_array($files)) {
							$arDv=avir_rnw_list_to_array($cond[2],'#');
							$cnt=count($arDv);
							$arrVal=$files;
							foreach ($arDv as $arDvS) {
								$arrVal=is_array($arrVal) && isset($arrVal[$arDvS]) ? $arrVal[$arDvS] : null;
							}
							if ($cond[3]==='!empty' and !empty($arrVal)) $match++;
						}
						if ($cond[0]==='$_POST' and $post and is_array($post)) {
							if (isset($post[$cond[2]]) and $post[$cond[2]]<>'delete') $match++;
						}
					}
					if ($cond[0]==='get_option') {
						if ($cond[2]==='empty' and empty(get_option(AVIR_RNW_PR.$cond[1]))) {
							$match++;
						}
					}
				}
				// Highlight associated input blocks that require input (watermark file for ex)
				if ($match>=$req_if_cond_count and $req_highlight && !($id==='watermark_enable' && isset($post['avir_rnw_wm_mode']) && $post['avir_rnw_wm_mode']==='text')) { // Alert
					foreach ($req_highlight as $err_row) {
						$feature=avir_rnw_search_arr_by_keyval($post_vars,'id',$id);
						$requires=avir_rnw_search_arr_by_keyval($post_vars,'id',$err_row);
						if ($v=$err_row and $fid=$requires['id']) {
							$form_highlight[$fid]=array('type'=>'submit_abort','highlight_row_id'=>$v);
							$form_stops[$prf.$err_row]=str_replace(
									array('%OPTION%',				'%FEATURE%'),
									array($requires['warn_title'],	$feature['warn_title']),AVIR_RNW_A_FRM_OPT_REQC_STOP);
						}
					}
				}
			}
		}
		if (isset($defaults[$prf.$id.'_save_db'])) 	$save_db=$defaults[$prf.$id.'_save_db']; 		else 	$save_db=NULL;

		$is_allowed_empty=0;
		if ($fc=='keepIfEmpty' and empty($post[$id])) {
			$is_allowed_empty=1;
		} elseif ($fc=='updateIfEmpty' and empty($post[$id])) {
			$is_allowed_empty=2;
		}
		
		if ($fc=='keepIfEmpty' or $fc=='updateIfEmpty' or 
				($fc=='isset' and isset($post[$id])) or ($fc=='!empty' and !empty($post[$id]))) {
			if (isset($defaults[$prf.$id.'_min_num'])) 	$min_num=(int)$defaults[$prf.$id.'_min_num']; 	else 	$min_num=NULL;
			if (isset($defaults[$prf.$id.'_max_num'])) 	$max_num=(int)$defaults[$prf.$id.'_max_num']; 	else 	$max_num=NULL;
			if (isset($defaults[$prf.$id.'_min_len'])) 	$min_len=(int)$defaults[$prf.$id.'_min_len']; 	else 	$min_len=NULL;
			if (isset($defaults[$prf.$id.'_max_len'])) 	$max_len=(int)$defaults[$prf.$id.'_max_len']; 	else 	$max_len=NULL;
			if (isset($defaults[$prf.$id.'_min_ids'])) 	$min_ids=(int)$defaults[$prf.$id.'_min_ids']; 	else 	$min_ids=NULL;
			if (isset($defaults[$prf.$id.'_max_ids'])) 	$max_ids=(int)$defaults[$prf.$id.'_max_ids']; 	else 	$max_ids=NULL;
			if (isset($defaults[$prf.$id.'_mmi_sep'])) 	$mmi_sep=$defaults[$prf.$id.'_mmi_sep']; 		else 	$mmi_sep=NULL;

			$list=NULL;	$chbox=NULL; $arr=array('_list','_chbox');
			foreach ($arr as $as) {
				if (isset($defaults[$prf.$id.$as]) and !is_array($defaults[$prf.$id.$as]) and $v=$defaults[$prf.$id.$as]) {
					$v=preg_replace('/\r|\n| /','',$v);
					${trim($as,'_')}=explode(',',$v);
					break;
				}
			}
			
			// Min/Max numbers
			$stop_alert='';
			if (isset($min_num) and is_numeric($val) and $val<$min_num) {	
				$val_set=$min_num;	$val_type=AVIR_RNW_W_MINIMUM;
			} elseif (isset($max_num) and is_numeric($val) and $val>$max_num) {	
				$val_set=$max_num;	$val_type=AVIR_RNW_W_MAXIMUM;
			
			// Min/Max str len
			} elseif (!$is_allowed_empty and isset($min_len) and mb_strlen($val)<$min_len) {	
				$val_1=$min_len;	
				if (!$val_set) $val_set=$val;	
				$val_type=AVIR_RNW_WP_OPT_MIN_LEN;
				$stop_alert=AVIR_RNW_A_OPT_IS_TOO_SHORT;
			} elseif (isset($max_len) and mb_strlen($val)>$max_len) {	
				$val_1=$max_len;
				if (!$val_set) $val_set=$val;	
				$val_type=AVIR_RNW_WP_OPT_MAX_LEN;
				$stop_alert=AVIR_RNW_A_OPT_WAS_TRIMMED;
			
			// Min/Max quantity of delimited strings
			} elseif (!$is_allowed_empty and $min_ids and $val and isset($mmi_sep) and (
															$val_1=substr_count($val,$mmi_sep)+1)<$min_ids) {	
				$val_set=avir_rnw_trim_string_after_x_occurance($val,',',($val_2=$min_ids));
				$val_type=AVIR_RNW_WP_OPT_MIN_IDS;
				$parse_alert=AVIR_RNW_A_OPT_IS_LOW_QUANT;
			} elseif ($max_ids and $val and isset($mmi_sep) and ($val_1=substr_count($val,$mmi_sep)+1)>$max_ids) {	
				$val_set=avir_rnw_trim_string_after_x_occurance($val,',',($val_2=$max_ids));
				$val_type=AVIR_RNW_WP_OPT_MAX_IDS;
				$parse_alert=AVIR_RNW_A_OPT_IS_EXC_QUANT;
			
			} elseif (isset($list) and !in_array($val,$list)) {	
				$val_set=$defaults[$prf.$id];	$val_type=AVIR_RNW_W_OPTION;
			
			// Checkbox
			} elseif (isset($chbox) and !in_array($val,$chbox)) {	
				$val_set=$defaults[$prf.$id];	$val_type='';
			
			// Set submitted field to default if isset w/no value
			} elseif (!$is_allowed_empty and empty($val) and $val!==0) {	
			
			// Empty values
			}  elseif ($is_allowed_empty==1) {
				$val=get_option($prf.$id);
			}  elseif ($is_allowed_empty==2) {
				$val='';
			}
		}
		
		if (isset($val_set) and $pf) {
			$val=$val_set;
			$skipAlerts=0; $alert_type=0; $alert_option=''; $alert_body='';
			if (isset($var['parse_alert']) and $v=$var['parse_alert']) $parse_alert=$v;
			//if (!$val_diff and isset($var['stop_diff'])) $skipAlerts=1;// String is silently processed
			if ($val_silent_set<>1 or $val_type) {
				$val_silent_set=0;
				if ($stop_alert) {
					if (isset($var['warn_title'])) $v=$var['warn_title'];
					$alert_type=2;
					$alert_option=$v;
					$alert_body=$stop_alert;
					$val_raw=$val_set;
					$save_db=0;
				} elseif (isset($var['warn_title']) and $v=$var['warn_title']) {
					$alert_type=1;
					$alert_option=$v;
					$alert_body=$parse_alert;
				} elseif (isset($var['stop_title']) and $v1=$var['stop_title'] and $v2=$var['stop_reqs']) {
					$alert_type=2;
					$alert_option=$v1;
					$alert_body=$parse_stop;
					$val_1=$val_initial;
					$val_2=$v2;
					$save_db=0;
				}
			}
			if ($val_diff and isset($var['stop_diff'])) {
				if ($alert_type==0) $alert_type=1;
				$v=str_replace(array('%VALUE%'),array($val_diff),$var['stop_diff']);
				$alert_body .=''.AVIR_RNW_HTML_LSA.avir_rnw_ucfirst($v).'';
			}
			$val=$val_set;
			$form_err_input_ids[]=$id;
			$v=str_replace(
				array('%OPTION%',				'%VALTYPE%',   '%NOWSET%',   '%VALUE%',      '%VALUE1%',    '%VALUE2%',    '%VALUE3%'),
				array('[ '.$alert_option.' ]',	$val_type,     $val,         $pf($val_raw),	 $val_1,         $val_2,        $val_3),
				$alert_body
			);
			if (!$val_silent_set) {
				$v=avir_rnw_ucfirst($v);
				if ($alert_type==1) $form_warnings[$prf.$id]=$v;
				if ($alert_type==2) {
					$form_stops[$prf.$id]=$v;
					$form_highlight[$id]=array('type'=>'submit_abort','highlight_row_id'=>$id);
				}
			}
		}
		$update_arr[$prf.$id]=$val;
		$update_arr[$prf.$id.'_save_db']=$save_db;
		
	}
	$return=array();
	$return['posted_vars']=avir_rnw_sanitize_array_recursive(wp_unslash($post));  // Sanitized at function lev via adv methods. Cannot use WP func due to improper removal of some string combinations.
	$return['form_warnings']=$form_warnings;
	$return['form_stops']=$form_stops;
	$return['form_highlight']=$form_highlight;
	$return['update_arr']=$update_arr;
	$return['form_err_input_ids']=$form_err_input_ids;
	return $return;
}
################################################
# CREATE HTML FORM & ORDER THE BLOCKS AND INPUT ELEMENTS
################################################
function avir_rnw_form_body($input,$return=NULL) {
	foreach ($input as $a=>$b) ${$a}=$b; unset($a,$b,$input); $output=array();
	
	$avir_felm=avir_rnw_form_elements('elem_html');
    $avir_felm['config_transfer']=array('label'=>esc_html__('Configuration backup and transfer','avir-image-resize-watermark-optimize'),'input'=>'<a class="button" href="'.esc_url(avir_rnw_config_admin_url()).'">'.esc_html__('Export or import configuration','avir-image-resize-watermark-optimize').'</a>','check_alert'=>'','notes'=>'<p>'.esc_html__('Download settings and your saved graphic, or validate a previous backup before applying it.','avir-image-resize-watermark-optimize').'</p>');
    $avir_felm['watermark_preview']=array('label'=>esc_html__('Watermark preview','avir-image-resize-watermark-optimize'), 'input'=>'<button type="button" class="button" id="avir-rnw-preview" data-url="'.esc_url(admin_url('admin-post.php')).'" data-nonce="'.esc_attr(wp_create_nonce('avir_rnw_v143_preview')).'" data-loading="'.esc_attr__('Rendering preview...','avir-image-resize-watermark-optimize').'" data-ready="'.esc_attr__('Preview ready. Settings are not saved.','avir-image-resize-watermark-optimize').'" data-stale="'.esc_attr__('Settings changed. Preview again to see the result.','avir-image-resize-watermark-optimize').'" data-error="'.esc_attr__('Preview failed. Check your settings and server upload limits, then try again.','avir-image-resize-watermark-optimize').'">'.esc_html__('Preview watermark','avir-image-resize-watermark-optimize').'</button><span class="spinner" id="avir-rnw-preview-spinner"></span><p id="avir-rnw-preview-status" role="status" aria-live="polite"></p><img id="avir-rnw-preview-image" alt="'.esc_attr__('Watermark preview on a light and dark sample','avir-image-resize-watermark-optimize').'" style="max-width:100%;height:auto" hidden>', 'check_alert'=>'', 'notes'=>'<p class="description">'.esc_html__('Preview your current settings, including unsaved changes and a newly selected graphic. Nothing is saved or applied to your Media Library. Save Options when you are satisfied.','avir-image-resize-watermark-optimize').'</p>');
    if (isset($text_form_draft) && is_array($text_form_draft)) $avir_felm=array_merge($avir_felm,avir_rnw_text_form_rows($text_form_draft));
	
	$output=array();
	$avir_ft=array();
	
	$val_highlight=array();
	if ($validation_results and isset($validation_results['form_highlight'])) {
		$val_highlight=$validation_results['form_highlight'];
	}
	
	$blocks_arr=avir_rnw_form_elements_blocks(NULL);
	
	$err_inp_ids=array();
	$found_show_tabs=array();
	$tabs='<ul class="avir-ui-tabs">';
	$i=0; $c=count($blocks_arr);
	foreach ($blocks_arr as $block) { $i++;
		$tabs .='<li><a href="#tabid_'.$block['table_id'].'">'.mb_strtoupper($block['block_title']).'</a></li>';
		if ($i==$c) $tabs .='<li><a id="show_all_tabs" href="#">'.mb_strtoupper(AVIR_RNW_FORM_BLK_SHOW_ALL).'</a></li>';
		// Find parent tab ID for children inputs with errors to open error tabs
		foreach ($form_inputs_err as $tab_child) {
			if (isset($block['block_el']) and $block_child=$block['block_el']) {
				$block_children=avir_rnw_list_to_array($block_child);
				foreach ($block_children as $child) {
					if (($v=$child)==$tab_child) {
						$found_show_tabs[$block['table_id']]='';
						$err_inp_ids[$child]=1;
						//$form_highlight[$fid]=array('type'=>'submit_abort','highlight_row_id'=>$v);
					}
				}
			}
		}
	}
	$tabs .='</ul>';
	// Render inputs
	foreach ($blocks_arr as $block) {
		$elm=array_map('trim', explode(',',$block['block_el']));
		$avir_ft[]['<div id="tabid_'.$block['table_id'].'" class="avir-tab-content">']='';
		$avir_ft[]['<hr class="avir_01">']='';
		$avir_ft[]['h2']=mb_strtoupper($block['block_title']);
		$avir_ft[]['<table>']='<table class="form-table" id="tbl_'.AVIR_RNW_PR.'form_'.$block['table_id'].'"';
		$avir_ft[]['<tbody>']='';
		foreach ($elm as $e) {
			if (isset($err_inp_ids[$e])) $error=1; else $error=0;
			$elm=$avir_felm[$e];
			$tr_id='';
			if (isset($elm['enabler_checkbox'])) {
				$tr_id=' id="'.$elm['enabler_checkbox'].'_'.$e.'"';
			} else {
				if (is_array($val_highlight) and array_filter($val_highlight)) {
					foreach ($val_highlight as $hi) {
						if (isset($hi['highlight_row_id']) and $hi['highlight_row_id']==$e) {
							$tr_id=' id="row_id_'.$e.'_attention_alrt"';
						}
					}
				} else {
					$tr_id=' id="row_id_'.$e.'"';
				}
			}
			$avir_ft[]['<tr'.$tr_id.'>']='';
			$avir_ft[]['<th>']=$elm['label'] ?? NULL;
			$guide_url=admin_url('admin.php?page='.AVIR_RNW_ADMIN_PGT_SETTINGS.'-guide#'.$block['table_id']);
			$avir_ft[]['<td>']=$elm['input'].''.$elm['check_alert'].''.$elm['notes'].'<p><a href="'.esc_url($guide_url).'" target="_blank" rel="noopener">'.esc_html__('Detailed instructions','avir-image-resize-watermark-optimize').'</a></p>';
			$avir_ft[]['</tr>']='';
		}
		$avir_ft[]['</tbody>']='';
		$avir_ft[]['</table>']='';
		$avir_ft[]['</div>']='';
	}
	// Finalize HTML elements
	$tbody='';
	$count=count($avir_ft);
	$i=0;
	$fsS='strstr'; $fsI='stristr';
	foreach ($avir_ft as $v1) {
		foreach ($v1 as $k2=>$v2) {
			$p=''; $o=''; $c='';
			if ($k2=='h2') { 
				$p="\n"; $o='<'.$k2.'>'; $c='</'.$k2.'>';
			} elseif ($fsS($k2,'table') or $fsI($k2,'h2')) { 
				$p="\n"; $o=$k2;
			} elseif ($fsS($k2,'tr') or $fsS($k2,'tbody')) {
				$p="\n\t"; $o=$k2;
			} elseif ($fsS($k2,'th') or $fsS($k2,'td') or $fsS($k2,'hr') or $fsS($k2,'div')) {
				$p="\n\t\t"; $o=$k2;
			}
			if ($fsS($k2,'<table')) {
				$o=trim('>',$k2);
				$v2 .='>';
			}
			$tbody .=$p.$o.$v2.$c;
		}
		$i++;
	}
	$tbody .='<input type="hidden" id="tab_selected_id" name="tab_selected_id" value="">';
	$output['found_show_tabs']=$found_show_tabs;
	$output['form_body']=$tabs.$tbody;
	if (isset($return)) return $output[$return]; else return $output;
}


################################################
# READ/WRITE FORM OPTION
################################################
/*
	Read current options for form. If value does not validate, write correct default value to DB and output correct value
	$a=AVIR_RNW_PR; $b='proc_max_size'; // $b='proc_sizes_to_proccess';
	$res=avir_rnw_get_set_option(array('opt'=>$a.$b));
	echo '<pre>'.print_r($res,1).'</pre>'; exit;
*/ 
function avir_rnw_get_set_option($input,$returnrs='option_val') { // 081623011346, On first defaults set, this duplicates 4565424568789
	foreach ($input as $a=>$b) ${$a}=$b; unset($a,$b,$input); $output=array();

	$option_val=NULL; $set_vars=NULL; $set_def=0; $status=NULL; $cur_val=NULL;
	if ($option_id=$oID) {
		
		$r=avir_rnw_settings_defaults(0);
		$defaults=(isset($r['defaults']) and $v=$r['defaults'] and is_array($v)) ? $v : NULL;

		if ($defaults and $option_id) {
			foreach (avir_rnw_options_validation_tokens($var=NULL) as $a=>$b) ${$a}=$b; unset($a,$b);
			if (isset($defaults[$option_id])) {
				# delete_option($option_id); // Debug
				# update_option($option_id,''); // Debug
				$def_val=$defaults[$option_id];
				$cur_val=$option_val=get_option($option_id);
					
				// If option value is not in DB
				if ($cur_val===false) {
					$set_def=true;
					$status='no option value in DB is present'; 
				// If out of range
				} else {
					// Drop down menu list
					if (isset($defaults[$o=$option_id.$list])) {
						$allowed=avir_rnw_list_to_array($defaults[$o]);
						if ($allowed and is_array($allowed) and !is_array($cur_val) and !in_array($cur_val,$allowed)) {	
							$set_def=true;
							$status='the input contains an item ['.$cur_val.'] that is not in allowed list of values['.$defaults[$o].']';
						}
					}
					// Checkbox
					if (isset($defaults[$o=$option_id.$chbx])) {
						$allowed=$defaults[$o];
						if ($cur_val<>0 and $cur_val<>$allowed) {
							$set_def=true;
							$status='checkbox input is ['.$cur_val.'] but only allowed to be [0] or ['.$allowed.']'; 
						}
					}
					// Numbers
					if (isset($defaults[$o=$option_id.$min_num])) {
						$required=$defaults[$o];
						if (!is_numeric($cur_val) or ($required and $cur_val<$required)) {
							$set_def=true;
							$status='input num is lower than min ['.$required.'] required'; 
						}
					}
					if (isset($defaults[$o=$option_id.$max_num])) {
						$required=$defaults[$o];
						if (!is_numeric($cur_val) or ($required and $cur_val and $cur_val>$required)) {
							$set_def=true;
							$status='input num is higher than max ['.$required.'] allowed'; 
						}
					}
					// Length
					if (isset($defaults[$o=$option_id.$min_len])) {
						$required=$defaults[$o];
						if (!is_array($cur_val) and mb_strlen($cur_val)<$required) {	
							$set_def=true;
							$status='string is shorter than ['.$required.'] required'; 
						}
					}
					if (isset($defaults[$o=$option_id.$max_len])) {
						$required=$defaults[$o];
						if (!is_array($cur_val) and mb_strlen($cur_val)>$required) {	
							$set_def=true;
							$status='string is longer than ['.$required.'] allowed'; 
						}
					}
					// Item number
					if (isset($defaults[$o=$option_id.$min_ids]) and isset($defaults[$s=$option_id.$mmi_sep])) {
						$required=$defaults[$o]; $separator=$defaults[$s];
						if (!is_array($cur_val) and $separator and (substr_count($cur_val,$separator)+1)<$required) {	
							$set_def=true;
							$status='the number of ['.$separator.'] separated values is less than ['.$required.'] required'; 
						}
					}
					if (isset($defaults[$o=$option_id.$max_ids]) and isset($defaults[$s=$option_id.$mmi_sep])) {
						$required=$defaults[$o]; $separator=$defaults[$s];
						if (!is_array($cur_val) and $separator and (substr_count($cur_val,$separator)+1)>$required) {	
							$set_def=true;
							$status='the number of ['.$separator.'] separated values is larger than ['.$required.'] allowed'; 
						}
					}
				}
				# Set default value
				if ($set_def and $def_val!==NULL) {
					$option_val=$def_val;
					if (avir_rnw_request_method()!=='POST' && avir_rnw_config_lock_state()!==null) update_option($option_id,$option_val);
				}
			}
		}
	}
	$output['set_to_def']=	$set_def;
	$output['status']=		$status;
	$output['option_id']=	$option_id;
	$output['cur_val']=		$cur_val;
	$output['option_val']=	$option_val;
	if (isset($returnrs)) return $output[$returnrs]; else return $output;
}

?>