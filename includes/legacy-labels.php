<?php
if (!defined('ABSPATH')) exit;

// Source definitions for the legacy settings UI, not a bundled language catalog.
function avir_rnw_register_legacy_labels() {
    if (defined('AVIR_RNW_SIZE_PX_SFX')) return;

// SHORTS
define('AVIR_RNW_SIZE_PX_SFX',			'px');
define('AVIR_RNW_HTML_BULLET',			'&bull;');
define('AVIR_RNW_HTML_LSA',				'<br>=>');

// TERMS
define('AVIR_RNW_W_SIZE',				__('size','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_EXCEEDS',			__('exceeds','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_MINIMUM',			__('minimum','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_MAXIMUM',			__('maximum','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_MINIMUM_NUM',		__('min','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_MAXIMUM_NUM',		__('max','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_MINIMUM_LEN',		__('min length','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_MAXIMUM_LEN',		__('max length','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_MINIMUM_NID',		__('minimum image IDs','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_MAXIMUM_NID',		__('maximum image IDs','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_DEFAULT',			__('default','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_OPTION',				__('option','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_SETTINGS',			__('settings','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_DEFAULT_VALUE',		__('default','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_IMPORTANT',			__('important','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_PROCESSED',			__('processed','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_PROCESSING',			__('processing','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_ID',					__('ID','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_AND',				__('and','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_W_OR',					__('or','avir-image-resize-watermark-optimize'));

// PHRASES
define('AVIR_RNW_P_MEDIA_INFO',			__('media info','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_P_MORE_SIZES',			__('more sizes','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_P_IS_UNDER',			__('is under','avir-image-resize-watermark-optimize'));

// STATEMENTS
define('AVIR_RNW_S_NOT_FOUND',			__('not found','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_S_SAVE_OPTIONS',		__('save options','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_S_CNI',				__('click on (i) icon for info.','avir-image-resize-watermark-optimize'));

// FORM OPTIONS
define('AVIR_RNW_WP_OPT_POS_SELECT',	__('select position','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_WP_OPT_POS_TOPLFT',	__('top left','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_WP_OPT_POS_TOPRGH',	__('top right','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_WP_OPT_POS_CENTER',	__('center','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_WP_OPT_POS_BOT_LFT',	__('bottom left','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_WP_OPT_POS_BOT_RGH',	__('bottom right','avir-image-resize-watermark-optimize'));

define('AVIR_RNW_WP_OPT_ENABLED',		__('enabled','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_WP_OPT_DISABLED',		__('disabled','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_WP_OPT_MIN_LEN',		__('minimum length of','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_WP_OPT_MAX_LEN',		__('maximum length of','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_WP_OPT_MIN_IDS',		__('minimum number of image IDs','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_WP_OPT_MAX_IDS',		__('maximum number of image IDs','avir-image-resize-watermark-optimize'));

// PROGRAM OPTION BLOCK TITLES
define('AVIR_RNW_FORM_BLK_RESIZING',	__('resizing','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_FORM_BLK_WATERMRK',	__('watermarking','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_FORM_BLK_METATAGS',	__('meta tagging','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_FORM_BLK_FEATURES',	__('features','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_FORM_BLK_TWEAKSOP',	__('tweaks','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_FORM_BLK_IMGPROCE',	__('image processing','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_FORM_BLK_SYS_OPTN',	__('maintenance','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_FORM_BLK_SHOW_ALL',	__('show all','avir-image-resize-watermark-optimize'));

// SECTION: FEATURES - OPTION NAMES
define('AVIR_RNW_SET_FTR_SCL_ENABLE',	__('enable features','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_IMG_LTB_ENABLE',	__('image lightbox','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_IMG_LT_CLASSES',	__('lightbox trigger classes','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_CUSTOM_IMG_CL',	__('dynamic size images','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_DIS_BR_RIGHTC',	__('disable right clicks','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_IMG_IDS_LIBLI',	__('show media ID data','avir-image-resize-watermark-optimize'));

// SECTION: IMAGE RESIZING
define('AVIR_RNW_SET_RESIZE_ENABLE',	__('enable resizing','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_MAXIMUM_WIDTH',	__('maximum width','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_MAXIMUM_HEIGHT',	__('maximum height','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_WATERM_ENABLE',	__('enable automatic watermarking','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_WATERM_POSITN',	__('watermark position','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_WATERM_SIZEPR',	__('watermark size','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_WATERM_SZ_USC',	__('watermark upscale','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_WATERM_POSMRG',	__('watermark margin','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_WATERM_TRANSP',	__('watermark opacity','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_WATERM_IMAGEF',	__('watermark image','avir-image-resize-watermark-optimize'));

// SECTION: TWEAKS - OPTIONS NAMES
define('AVIR_RNW_SET_IMG_SCL_ENABLE',	__('enable tweaks','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_CLEAR_HTAG_FL',	__('stop floating headers','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_ADJ_ORDLIST_WRP',	__('stop lists overlapping images','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_IMG_REME_CAPT',	__('turn OFF image captions in editor','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_IMG_REMV_CAPT',	__('hide image captions on page load','avir-image-resize-watermark-optimize'));

// SECTION: ALT TAGS - OPTIONS NAMES
define('AVIR_RNW_SET_IMAGEM_ENALTF',	__('generate image titles and ALT text','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_IMAGEM_ALTPRF',	__('ALT tag prefix','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_IMAGEM_ALTSFX',	__('ALT tag suffix','avir-image-resize-watermark-optimize'));

// SECTION: IMAGE PROCESSING - OPTIONS NAMES
define('AVIR_RNW_SET_IMAGE_QUALITY',	__('image quality','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_PROC_IGN_RFNM',	__('resize: ignore filenames','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_PROC_IGN_WFNM',	__('watermark: ignore filenames','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_REMIGNSTR_ALT',	__('remove ignore terms from ALT text','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_PROC_MIN_IMGT',	__('watermark image sizes','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_PROC_MIN_IMGZ',	__('watermark minimum image size','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_PROC_MAX_IMGZ',	__('watermark maximum image size','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_PRC_IMG_SIZES',	__('watermark image size tokens','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_IMAGE_INTERLA',	__('enable interlacing','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_SET_PROCESS_IMGID',	__('Image IDs to process','avir-image-resize-watermark-optimize'));

// SECTION: MAINTENANCE - OPTIONS NAMES
define('AVIR_RNW_SET_RESET_OPT_DF',	__('reset all options','avir-image-resize-watermark-optimize'));

// FORM VALIDATION REQUIREMENTS
define('AVIR_RNW_VD_LEADING_SPACE',		__('leading space','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_VD_TRAILING_SPACE',	__('trailing space','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_VD_STRING_NAME',		__('the input is allowed to have letters, numbers, %SYMBOLS%','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_VD_STRING_NAME_NA',	__('the following (highlighted in yellow) are not allowed: %VALUE%','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_VD_CLASS_NAME',		__('class name is allowed to have letters, numbers, dashes ( - ) and underscores( _ )','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_VD_INPUT_ALLOWED',		__('the input is allowed to have %ALLOWED%','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_VD_CLASS_NAME_NA',		__('the submitted value contained the following characters that are not allowed: %VALUE%','avir-image-resize-watermark-optimize'));


// COMMON COMMENTS
define('AVIR_RNW_COM_VIEW_ALL_IMGS',	'to see all image sizes generated by the WordPress after you upload an image, enable "'.avir_rnw_ucfirst(AVIR_RNW_SET_IMG_IDS_LIBLI).'" option under ['.avir_rnw_ucfirst(AVIR_RNW_FORM_BLK_FEATURES).'] tab and navigate to the Media Library and switch the view from GRID to LIST type.');


// SECTION: IMAGE RESIZING - OPTIONS COMMENTS
define('AVIR_RNW_CMT_RESIZE_ENABLE',	'resize primary library image on upload. Other sizes are automatically generated by the WordPress. '.avir_rnw_ucfirst(AVIR_RNW_COM_VIEW_ALL_IMGS));
define('AVIR_RNW_CMT_MAXIMUM_WIDTH',	__('limit primary post image size <b>width</b> to X pixels','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_MAXIMUM_HEIGHT',	__('limit primary post image size <b>height</b> to X pixels','avir-image-resize-watermark-optimize'));

// SECTION: IMAGE WATERMARK - OPTIONS COMMENTS
define('AVIR_RNW_CMT_WATERM_ENABLE',	__('Enable this only when you are ready to watermark new uploads. You can save your watermark settings and preview them while processing is off. Watermarking changes image files.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_REMIGNSTR_ALT',	__('remove the above specified terms that are used for bypassing resizing and watermarking from the generated ALT tag text.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_WATERM_POSITN',	__('select the location of watermark placement.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_WATERM_SIZEPR',	__('the watermark size is expressed as percentage relative to the width of the uploaded image.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_WATERM_SZ_USC',	__("Enlarge the watermark image if it's too small for larger images by adjusting its resolution to match the required watermark size. Keep in mind that the enlargement of the watermark can make it appear a bit blurry when it's expanded for large images. Uploading a larger watermark image will help if you needed it to fill larger space over an original image.",'avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_WATERM_POSMRG',	__('The distance of a watermark from the edge of an image expressed as a relative percentage of the image\'s size.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_WATERM_TRANSP',	__('this option, also known as transparency, blending or fading, adjusts the degree of opacity for the overlaid watermark image. This makes the watermark blend seamlessly with the underlying original image.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_WATERM_IMAGEF',	__('uploaded JPG or PNG watermark image should be around 500px or larger. Watermarking supports PNG 24bit files with transparency.','avir-image-resize-watermark-optimize'));

// SECTION: FEATURES - OPTIONS COMMENTS
define('AVIR_RNW_CMT_FTR_SCL_ENABLE',	__('This option is here to enable or disable this entire features set while preserving the actual feature settings for convenience. <b>IMPORTANT!</b> After making changes, clear any cache created by the WordPress page speed optimization plugins.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_CMT_LTB_ENABLE',	__('this option allows website visitors to click on and view any image full screen. Specify any additional image class names below, which will trigger the lightbox feature.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_IMG_LT_CLASSES',	__('list comma separated class names that you would also like the lightbox feature to be applied to. The default class that applies to WordPress images is "<b>wp-image-</b>". This is a partial string match therefore any part of the class name that is entered will trigger the lightbox feature.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_CUSTOM_IMG_CL',	__('When using the Classic Editor to insert images, enabling this option will insert a larger image that dynamically resizes upon page load, adapting to the screen size. Additionally, when aligning the image left or right, the text will wrap around it.','avir-image-resize-watermark-optimize')); // The custom css file is located in:<br>%CSS_LOCATION_DIR%.
define('AVIR_RNW_CMT_DIS_BR_RIGHTC',	__('Discourage casual copying by disabling certain browser interactions. This cannot prevent screenshots or downloads.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_IMG_IDS_LIBLI',	__('Enabling this option lets you view media ID numbers, additional images sizes, and links for images uploaded to the library. To access this data, switch the WordPress Media Library to List view.','avir-image-resize-watermark-optimize'));

// SECTION: TWEAKS - OPTIONS COMMENTS
define('AVIR_RNW_CMT_IMG_SCL_ENABLE',	__('enable content tweaks per configuration below. This option is here to enable or disable this entire section while preserving the actual settings for convenience.
<hr>IMPORTANT: After making changes, clear any cache created by the WordPress page speed optimization plugins.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_CLEAR_HTAG_FL',	__('position specified header tags on next line (below) the left or right aligned images. List the header tags separated with commas. Recommended using h1,h2. Allowed tags are h1, h2, h3, h4','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_ADJ_ORDLIST_WRP',	__('when using floated right or left images next or inside the bulleted or numbered lists, it often causes the numbers or bullets overlap images, causing layout issues. This tweak fixes this issue (the results may vary with various templates).','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_IMG_REME_CAPT',	__('prevent the WP Classic Editor from automatically adding image captions for images inserted in posts using the [Add Media] button.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_IMG_REMV_CAPT',	__('remove all image captions that were added to posts using a WP Classic Editor while using this plugin. This removal happens dynamically when pages are displayed to website visitors. It does not alter the existing post content stored in the WordPress database. This feature can be enabled or disabled at any time as needed.','avir-image-resize-watermark-optimize'));

// SECTION: ALT TAGS - OPTIONS COMMENTS
define('AVIR_RNW_CMT_IMAGEM_ENALTF',	__('Generate title-case alternative text from filenames and normalize the default title of new images. Separate words with dashes, underscores or spaces.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_IMAGEM_ALTPRF',	__('(optional) - insert a prefix <u>before</u> the text taken from image filename. A space is added automatically unless exact spacing is selected.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_IMAGEM_ALTSFX',	__('(optional) - insert a suffix <u>after</u> the text taken from image filename. A space is added automatically unless exact spacing is selected.','avir-image-resize-watermark-optimize'));

// SECTION: IMAGE PROCESSING - OPTIONS COMMENTS
define('AVIR_RNW_CMT_IMAGE_QUALITY',	__('10=low quality(small files), 100=best quality (large files). Recommended value 60-85% or lower. This adjustment is only applicable when you upload images with image <b>resizing</b> or <b>watermarking</b> options <b>enabled</b>.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_PROC_IGN_RFNM',	__('<b>do not</b> resize images that contain specified terms in the image filenames. Comma separated list.
<br><b>Example:</b> [ logo-site-graphics.jpg ] <b>enter</b> [ -site-graphics ] to stop resizing images that contain this term.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_PROC_IGN_WFNM',	__('<b>do not</b> watermark images that contain specified terms in the image filenames Comma separated list.
<br><b>Example:</b> [ image1-nw.jpg ] - enter [ -nw ] to stop watermarking images that contain this term.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_PROC_MIN_IMGT',	__('smallest and largest image dimensions that will trigger process for images to be <b>resized</b> and <b>watermarked</b>. If an uploaded image is below or above these dimensions, it will be added to the image library without any changes.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_CMT_PRC_IMG_SIZES',	'enter token [ <b>all</b> ] to watermark all image sizes or list the [image size tokens] separated by comma.<br><b>Current WordPress default image size tokens are:</b> %IMG_SIZES%
<br><br><b><b>Note:</b></b> The token for the post primary image is [ <b>full</b> ] if you only want the primary image processed. Some themes and plugins may generate additional image sizes (tokens). '.avir_rnw_ucfirst(AVIR_RNW_COM_VIEW_ALL_IMGS));
define('AVIR_RNW_CMT_IMAGE_INTERLA',	'Interlacing allows images to display in lower resolution before the complete image data is loaded. This option modifies images upon upload to the media library when either ['.AVIR_RNW_SET_RESIZE_ENABLE.'], ['.AVIR_RNW_SET_WATERM_ENABLE.'] or both options are enabled.');
define('AVIR_RNW_CMT_PROCESS_IMGID',	'to process images that are already uploaded, enter their IDs separated by commas and click the [<b>'.AVIR_RNW_S_SAVE_OPTIONS.'</b>] button. The images will then be processed according to the current plugin settings. Use the option ['.AVIR_RNW_SET_IMG_IDS_LIBLI.'] under the tab ['.AVIR_RNW_FORM_BLK_FEATURES.'] to get image IDs in Media Library GRID view.');
define('AVIR_RNW_CMT_PROC_IGN_PLH1',	__('if image filename is [ image1-nw.jpg ] enter [ -nw ] to ignore image. Case sensitive.','avir-image-resize-watermark-optimize'));


// SECTION: MAINTENANCE - OPTIONS COMMENTS
define('AVIR_RNW_CMT_RESET_OPT_DF',	__('sets all options to original values to help fix any misconfigurations','avir-image-resize-watermark-optimize'));

// FEATURE INFO ICON EXPANDABLE TOOLTIPS
define('AVIR_RNW_ETT_RESIZE_ENABLE',	"this option resizes any uploaded JPG or PNG image to have a maximum size as specified. It will proportionally resize an image without altering its aspect ratio to make it fit the maximum width and height dimensions as configured. <br><br>When the image is resized, it's saved as a primary post image along with other sizes as generated by WordPress. 
<br><br>Note: other sizes generated by wordpress may also contain the original resolution version of an image.
<br><br>The quality of the saved image can be set using the [<b>".avir_rnw_ucfirst(AVIR_RNW_SET_IMAGE_QUALITY)."</b>] setting.");
define('AVIR_RNW_ETT_WATERM_ENABLE',	__('Apply a logo or typed text to your images. The watermark is permanently embedded in the selected image files. Keep original images before processing.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_ETT_REMIGNSTR_ALT',	"If you've activated the [".avir_rnw_ucfirst(AVIR_RNW_SET_IMAGEM_ENALTF)."] feature and used certain terms in image filenames to bypass resizing and watermarking through the [".avir_rnw_ucfirst(AVIR_RNW_SET_PROC_IGN_RFNM)."] and [".avir_rnw_ucfirst(AVIR_RNW_SET_PROC_IGN_WFNM)."] options, this setting lets you eliminate those added terms from the generated ALT tags. This results in a cleaner ALT text presentation.");
define('AVIR_RNW_ETT_IMAGEM_ENALTF',	__('An ALT tag, short for "alternative tag," is a descriptive attribute used in HTML to provide text-based information about an image. It is primarily used for search engine image indexing and accessibility purposes, allowing screen readers to describe the image to visually impaired users. ALT tags also serve as fallback content when an image fails to load, providing a brief description of the image for users.
<br><br>With this option enabled, a descriptive filename supplies the initial alternative text and default Media Library title. Review the alt text for accessibility and accuracy. Existing custom values are preserved during automatic processing.
<br><br>Additionally, you can specify a Prefix and a Suffix for your ALT tags that are generated from the image filename.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_ETT_CUSTOM_IMG_CL',	'When you use the WordPress Classic Editor to insert a medium, large, or full-size image into your post, the plugin will automatically add an image style name like "avir-cust-pc-<b>50</b>" (visible in the editor\'s text view tab). To adjust the image size, simply modify the number (<b>50</b>) in the style name. You can decrease or increase the image\'s maximum width size on the screen by specifying a percentage from <b>10%</b> to <b>100%</b> in increments of 10% (e.g., 10%, 20%, 30%,...).
<br><br>
When images are aligned left or right, all other content elements will automatically wrap around them. You can also remove the suffix <b>-pc-50</b>	 from "avir-cust-pc-50" and the image will obey the small/medium/large/full attributes as specified by the editor.																																																																								<br><br>Although the WordPress editor does not display dynamic image sizes, when you preview your post, you will observe that the images adapt their size based on the browser window size. This allows the images to fit within the available page space and adjust accordingly to accommodate the surrounding text.<br />
<hr>Example usage: 
<br>1. Use <b>['.AVIR_RNW_SET_RESIZE_ENABLE.']</b> feature and set <b>['.AVIR_RNW_SET_MAXIMUM_WIDTH.']</b> and <b>['.AVIR_RNW_SET_MAXIMUM_HEIGHT.']</b> to </b>1000px</b>
<br>2. <b>['.avir_rnw_ucfirst(AVIR_RNW_SET_IMG_SCL_ENABLE).']</b> and enable <b>['.AVIR_RNW_SET_CUSTOM_IMG_CL.']</b> option
<br>3. Upload an image to the media library
<br>4. In the post editor, write a paragraph and at the beginning of text add an image (click on Add Media button) while selecting "Alignment Left" and a "Medium" size image. If you need to change the size of the image, switch the editor from Visual to Text mode. Find the image code and change <u>avir-cust-pc-<b>45</b></u> number to <b>30</b> for example, to make image smaller.
<br>5. Preview the post. You will see how with different browser window sizes the image is scalling and the text is wrapping around the image to adjust for the screen size variations.<br />
<hr><font color=red><b>IMPORTANT:</b></font> After inserting the image, avoid modifying it within the WP Visual editor, except for using the alignment buttons. Do not click on the image EDIT button in Visual Editor tab as it will disable the dynamic image functionality..');
define('AVIR_RNW_ETT_CLEAR_HTAG_FL',	__('When using WP media library to align images <b>left</b> or <b>right</b>, WP uses the "<b>float</b>" property to align the images. This means that all content around these images will wrap around images, sometimes breaking the layout. If you want page headings to automatically start on a new line and below the floated elements, you can enable this option by specifying which heading tags should be affected. Alternatively, you can disable this option and manually insert a <b>[avir_rnw_clear_float]</b> shortcode right before any page item to position it below the floated elements.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_ETT_PROCESS_IMGID',	__("After processing images that have been uploaded, it's necessary to refresh your browser cache in order to see the changes in WordPress' library. To refresh the library page, use CTRL+SHIFT+R (PC) or Shift+Command+R (MAC/Safari). Avoid processing images multiple times as it can decrease image quality and result in overlapping watermarks.",'avir-image-resize-watermark-optimize'));

// TEXT/COMMENTS/ALERTS
define('AVIR_RNW_A_OPTIONS_UPDATED',	__('<b>settings updated</b> successfully!','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_OPTIONS_NOUPDATE',	__('<b>no changes</b> in configuration. Options are <b>not</b> updated.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_ALL_OPTIONS_RESET',	'<b>all options have been reset to defaults</b>. Please configure your settings. <br>You will need to check boxes for ['.(AVIR_RNW_SET_RESIZE_ENABLE).'] or ['.(AVIR_RNW_SET_WATERM_ENABLE).'] options for resizing and watermark processing.');
define('AVIR_RNW_A_OPTIONS_FIRST_TMS',	__('<b>all options have been set to defaults</b>. Please continue to configure the plugin options.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_OPTIONS_DELET_TMS',	__('all options and temporary image files have been deleted.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_OPTIONS_DELET_UNI',	__('all options have been deleted for plugin uninstallation.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_ENABLE_GD_LIBRPHP',	__('This plugin requires a functioning PHP GD extension. Please install the extension first and then return to this page to ensure this warning no longer appears.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_FRM_OPT_REQC_STOP',	__('<b>[%OPTION%]</b> is required to in order to use <b>[%FEATURE%]</b> feature','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_PROCESSED_IMG_FIL',	__('processed image IDs:','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_PROCESSED_IMG_FIN',	__('no valid image IDs to process','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_WRONG_IMGTOKEN_VL',	__('the following tokens are not in the list of image sizes generated by WordPress: [ <b>%TOKENLIST%</b> ]. Check the entered values to compare with the list from WordPress available image sizes:','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_PROCESSED_IMG_STA',	__('# <b>%IMAGE_ID%</b> %IMAGE_PATH% - %STATUS%','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_PROCESSED_IMG_SII',	__('<b>Submitted image IDs:</b> %IMAGE_ID%','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_BATCH_IMIDS_NENAB',	'<b>the image processing is currently disabled</b>. You need to enable either or both [<b>'.AVIR_RNW_SET_RESIZE_ENABLE.'</b>] and [<b>'.AVIR_RNW_SET_WATERM_ENABLE.'</b>] options to use [<b>'.AVIR_RNW_SET_PROCESS_IMGID.'</b>] function');
define('AVIR_RNW_A_RESP_IM_BLOCK_EDT',	__('this option requires a <b>Classic Editor</b> plugin installed and enabled. You currently have a <b>Block Editor</b> enabled. To enable WP Classic Editor, install the "Classic Editor" plugin then go to <b>Settings</b>=><b>Writing</b> and set <b>default</b> editor to <b>Classic</b>.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_FEATURE_UPD_CACHE',	__('<b>Note:</b> if you utilize website cache functions and make any modifications within this section, it might be necessary to clear the cache for the changes to take effect.','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_IMG_SIZE_EXCEEDSZ',	'the image size %EXC_OR_UND% the required size allowed to be processed. The image ID %IMAGE_ID% has dimensions [<b>%DIMENSIONS%px</b>] but the allowed image size has to have a minimum [<b>%MINSIZE%px</b>] and maximum [%MAXIMUM%px] per [<b>'.AVIR_RNW_SET_PROC_MIN_IMGT.'</b>] setting.');


// PHRASES
define('AVIR_RNW_A_OPT_WAS_NOT_UPD',	'<b>%OPTION%</b> option was <b><u>not</u> updated</b> because the value [ <b>%VALUE1%</b> ] failed <b>requirements:</b>'.AVIR_RNW_HTML_LSA.'%VALUE2%');
define('AVIR_RNW_A_OPT_WAS_OUT_OFR',	__('<b>%OPTION%</b> was out of range and is now set to %VALTYPE% [ %NOWSET% ]','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_OPT_HAD_INV_CHR',	__('<b>%OPTION%</b> had invalid characters or symbols and has been updated to %VALTYPE% [ %NOWSET% ]','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_OPT_WAS_TRIMMED',	__('<b>%OPTION%</b> is required to have %VALTYPE% <b>%VALUE1%</b> characters and has not been updated','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_OPT_IS_TOO_SHORT',	__('<b>%OPTION%</b> is required to have a %VALTYPE% <b>%VALUE1%</b> characters','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_OPT_IS_LOW_QUANT',	__('The <b>%OPTION%</b> of [<b>%VALUE1%</b>] requires at least [<b>%VALUE2%</b>] for <b>%VALTYPE%</b> that can be processed','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_OPT_MINIMUM_LEN',	__('The <b>%OPTION%</b> requires at least [<b>%VALUE1%</b>] characters','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_A_OPT_IS_EXC_QUANT',	__('The <b>%OPTION%</b> of [<b>%VALUE1%</b>] exceeded the limit of [<b>%VALUE2%</b>] for <b>%VALTYPE%</b> that can be processed at a time. It was reduced to: <b>%VALUE%</b>','avir-image-resize-watermark-optimize'));

// HTML ELEMENTS
define('AVIR_RNW_E_SAVE_BUTTON',		__('Save Options','avir-image-resize-watermark-optimize'));
define('AVIR_RNW_PLUGIN_DEVLP',			'by <a href="https://avirmedia.com">'.AVIR_RNW_AUTHOR_ID.'</a>');

}
if (did_action('init')) avir_rnw_register_legacy_labels();
else add_action('init','avir_rnw_register_legacy_labels',0);
