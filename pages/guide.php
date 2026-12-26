<?php
if (!defined('ABSPATH')) exit;
function avir_rnw_render_guide() {
    if (!current_user_can('manage_options')) return;
    $sections = array(
        'start' => array('Getting started', <<<'HTML'
<p>AVIR Image Tools can prepare images for publication as you upload them: add a watermark, resize large images, compress JPEGs and generate image titles and alt text. You can also improve how images appear in posts and pages.</p>
<h3>Install and set up</h3>
<ol>
    <li>In WordPress, go to <strong>Plugins &gt; Add New</strong>. Search for AVIR Image Watermark, Resize &amp; Optimize, install it and activate it.</li>
    <li>Open <strong>AVIR Image Tools</strong> in the admin menu. On a new installation, only the Media Library information feature is enabled.</li>
    <li>Choose the features you want in the relevant settings tabs. Click <strong>Save Options</strong> to apply changes.</li>
    <li>Upload a disposable test image. Check the result in the Media Library and test any presentation features on a sample post before using them across your site.</li>
</ol>
<h3>Requirements</h3>
<p>WordPress 4.9 or later and PHP 7.0 or later are required. Image processing needs PHP GD with JPEG and PNG support. The settings interface also uses PHP mbstring. To replace image files safely, the plugin needs a writable private temporary directory outside the web root, on the same filesystem as the uploads. Ask your hosting provider if the settings screen reports a storage problem.</p>
<p class="avir-rnw-guide-warning"><strong>Keep your original images.</strong> Resizing, compression and watermarking change the image files. Deactivating the plugin does not reverse those changes. Keep a separate backup and, if needed, enable the original-image retention option before processing.</p>
HTML
        ),
        'resize_block' => array('Resizing and JPEG compression', <<<'HTML'
<p>Limit the dimensions of new images to reduce the amount of storage and bandwidth they may require.</p>
<ol>
    <li>Open <strong>Resizing</strong> and select <strong>Enable resizing</strong>.</li>
    <li>Enter the <strong>Maximum width</strong> and <strong>Maximum height</strong> in pixels. AVIR fits the primary image within both limits, preserving its proportions. Smaller images are not enlarged.</li>
    <li>Under <strong>Image Processing</strong>, set the JPEG <strong>Image quality</strong>. A lower setting can reduce file size but may also reduce image detail. Optional interlacing changes how supported images load.</li>
    <li>Click <strong>Save Options</strong>. Upload a test JPEG or PNG and check the full-size image dimensions and quality in the Media Library.</li>
</ol>
<p class="avir-rnw-guide-note"><strong>Additional image sizes:</strong> WordPress generates its own thumbnails and other sizes. The maximum width and height apply to the primary image, not every generated size.</p>
HTML
        ),
        'watermark_block' => array('Watermarking', <<<'HTML'
<p>Open <strong>Watermarking</strong> and leave automatic watermarking off until you have configured and previewed the watermark. Choose a <strong>Watermark type</strong>.</p>
<h3>Use a logo or graphic</h3>
<ol>
    <li>Select <strong>Image / logo</strong>.</li>
    <li>Under <strong>Watermark image</strong>, select a JPEG or transparent PNG. The limit for new watermark uploads and preview graphics is 12 megapixels and 20 MB. Your server may impose a lower upload limit.</li>
    <li>Set the relative watermark size. Use <strong>Watermark upscale</strong> if you want to enlarge a small graphic.</li>
</ol>
<h3>Use text</h3>
<ol>
    <li>Select <strong>Text</strong> and enter up to 150 characters in <strong>Watermark text</strong>, such as a copyright notice or website address.</li>
    <li>Choose the font family, style and color. Set the text height from 1 to 20% of the image height, capped at 512 pixels before resizing.</li>
    <li>Preview your text. AVIR reduces its size if necessary to fit within the image margins. If the text cannot fit at a usable size, the watermark is skipped.</li>
</ol>
<h3>Position, preview and enable</h3>
<ol>
    <li>Set the watermark position, edge margin and opacity.</li>
    <li>Under <strong>Image Processing</strong>, choose the image sizes to watermark. Enter <code>all</code> for all available sizes, or select individual size tokens.</li>
    <li>Click <strong>Preview watermark</strong> to view your current settings on a temporary sample. You can preview unsaved text or a newly selected graphic without saving the changes.</li>
    <li>Turn on <strong>Enable automatic watermarking</strong>, click <strong>Save Options</strong>, then upload a disposable test image. Check the full-size image and the selected generated sizes.</li>
</ol>
<p class="avir-rnw-guide-note"><strong>Switching modes:</strong> Only the selected watermark type is applied. Changing the type does not remove the saved logo or text. A watermark already present in an uploaded image is not removed.</p>
<h3>Font availability</h3>
<p>Font faces depend on your server. Serif and monospace require GD FreeType and a matching installed font. Sans-serif falls back to the built-in ASCII bitmap font if a matching font is unavailable. The bitmap font supports regular, bold, italic and bold italic. For non-ASCII text, use a server font with the appropriate glyphs and check the preview. No external font service is used.</p>
<p class="avir-rnw-guide-warning"><strong>Watermarks become part of the image.</strong> Under Image Processing, enable <strong>Retain original image files</strong> before processing if you want a recoverable copy, subject to its storage limit. Also keep a separate backup.</p>
HTML
        ),
        'data_meta_tags' => array('Image SEO and Meta Tagging', <<<'HTML'
<h3>Clean uploaded image filenames</h3>
<p>Enable <strong>Normalize image filenames</strong> to clean repeated spaces, underscores, dashes, smart quotes and stray invisible characters in new verified image uploads. Enable <strong>Preserve filename capitalization</strong> to keep the original case. The normalization also supports verified sideloads and preserves international letters. WordPress and other upload filters can still alter filenames. Existing filenames and non-image uploads are unchanged by this option.</p>
<h3>Generate image titles and alt text</h3>
<ol>
    <li>Under <strong>Meta Tagging</strong>, enable <strong>Generate image titles</strong>, <strong>Generate ALT text from filenames</strong> or both.</li>
    <li>Choose the metadata capitalization. With <strong>Preserve original capitalization</strong>, a file named <code>Blue-Ceramic-Vase.jpg</code> generates <strong>Blue Ceramic Vase</strong>, even if the stored filename is lowercase. You can also select <strong>Capitalize words</strong> or <strong>Lowercase</strong>.</li>
    <li>Optionally configure prefixes, suffixes and <strong>Remove video still suffixes</strong>. Spacing around prefixes and suffixes is automatic unless <strong>Use exact prefix and suffix spacing</strong> is selected. Recognized trailing video timecodes and still identifiers can be removed. Technical identifiers such as <code>027-CH05</code> and spaced separators are retained. Under Image Processing you can remove filename terms used to bypass processing from the generated alt text.</li>
    <li>Save your settings and upload a test image. Review the Title and Alternative Text fields in the Media Library.</li>
</ol>
<p>Automatic processing preserves existing nonempty alt text. An explicit batch operation can replace it. A distinct supplied or embedded title is kept, and batch processing or metadata regeneration does not change existing attachment titles. The plugin does not add HTML title attributes to images in articles.</p>
<p class="avir-rnw-guide-note"><strong>Write useful alt text.</strong> Name images descriptively, then check the generated alt text against the image and its context. Change it as needed for readers who rely on assistive technology.</p>
HTML
        ),
        'image_processing' => array('Image Processing', <<<'HTML'
<h3>Control which images are processed</h3>
<p>Set separate filename exclusion terms for resizing and watermarking. They are case-sensitive and match anywhere in a filename. Minimum and maximum image dimensions limit eligible uploads; the watermark size tokens specify which generated sizes are watermarked.</p>
<p>For an individual attachment, select <strong>AVIR processing exclusion</strong> in the attachment details to exclude it from both automatic and manual AVIR processing.</p>
<h3>Retain original image files</h3>
<p>If <strong>Retain original image files</strong> is enabled before processing, AVIR stores the primary JPEG or PNG and its existing sizes in private, non-autoloaded database options, up to 8 MB of original file bytes per attachment. If the backup cannot be created or no longer covers the files, AVIR skips processing.</p>
<p>These backups increase database size and preserve the files as they existed before AVIR processing. WordPress may already have resized them.</p>
<h3>Process or restore an individual image</h3>
<ol>
    <li>Open the Media Library in List view and choose <strong>AVIR image tools</strong> for the image.</li>
    <li>Review the last measured file sizes or choose an available processing or restoration action. Confirm the operation before applying it.</li>
</ol>
<p><strong>Restore retained originals</strong> overwrites the current files and metadata only if the same file set and attachment path are available. <strong>Discard retained backup</strong> permanently deletes the backup, not the current image.</p>
<h3>Process a batch of existing images</h3>
<p class="avir-rnw-guide-warning"><strong>Before processing existing images:</strong> back up the original files. AVIR records fingerprints after successful watermarking and skips unchanged recorded files on subsequent watermarking. Images watermarked by earlier versions without fingerprints or changed by other software may receive another watermark.</p>
<ol>
    <li>In <strong>Features</strong>, enable <strong>Show media ID data</strong> and save.</li>
    <li>In Media Library List view, find the attachment IDs of the images you want to process.</li>
    <li>In Image Processing, enter up to 20 comma-separated IDs under <strong>Image IDs to process</strong>.</li>
    <li>Click <strong>Save Options</strong>. Start with a small test batch and inspect the results before processing more images.</li>
</ol>
HTML
        ),
        'data_features_tags' => array('Image presentation and lightbox', <<<'HTML'
<p>Turn on <strong>Enable features</strong> to use the frontend features you select. <strong>Show media ID data</strong> and <strong>AVIR editor tools</strong> work independently of this master switch.</p>
<h3>Place responsive images beside text</h3>
<ol>
    <li>Enable <strong>Dynamic size images</strong> and save.</li>
    <li>In the Classic Editor, click <strong>Add Media</strong>, select an image, choose left, right or center alignment and an image size, then insert the image.</li>
    <li>Preview the article at desktop and mobile widths. AVIR adds responsive classes, uses different sizing percentages for portrait and landscape images and selects an appropriate source size when available.</li>
</ol>
<h3>Use the Classic Editor image tools</h3>
<ol>
    <li>Enable <strong>AVIR editor tools</strong> in Features.</li>
    <li>In a post or page, click an image and open the AVIR image icon in the editor toolbar. Choose the relevant width, alignment, spacing or lightbox option. Responsive width options require Dynamic size images and a medium, large or full-size image. For captioned images, use the available compatible widths and native caption controls for other formatting.</li>
    <li>Use <strong>Image properties</strong> to view the attachment ID when available, dimensions, alt text and URL. Choose <strong>Reset AVIR formatting</strong> to remove AVIR sizing, spacing and lightbox exclusion classes from an uncaptioned image without removing WordPress classes or alignment.</li>
    <li>To clear floating images or add a vertical gap, use <strong>Clear floating images</strong> or <strong>Insert vertical spacer</strong>. The element is added after the selection.</li>
</ol>
<p>Use the menu's <strong>How to use</strong> option for a quick reminder. Undo reverses an edit. In the Block Editor, use the AVIR Clear Float block when needed, or the native Spacer and Image blocks. The special responsive insertion workflow is designed for the Classic Editor; AVIR does not replace other AVIR Tags integrations or third-party page builders.</p>
<h3>Let visitors enlarge images</h3>
<p>Enable <strong>Image lightbox</strong> to open matching images in an overlay when visitors click them. The default trigger is the partial class name <code>wp-image-</code>. Add comma-separated class name fragments as needed. For uncaptioned images, the Classic Editor tools can exclude a selected image from the lightbox.</p>
<h3>Media information and right-click options</h3>
<p><strong>Show media ID data</strong> adds the Media Info column in Media Library List view, including image URLs and file sizes. <strong>Disable right clicks</strong> restricts browser context menus and selection, but cannot prevent downloads or screenshots.</p>
HTML
        ),
        'data_img_size_tags' => array('Tweaks and theme compatibility', <<<'HTML'
<p>Theme-dependent tweaks help adjust the spacing and flow of articles around images. Turn on <strong>Enable tweaks</strong> and select the options relevant to your theme.</p>
<ul>
    <li><strong>Stop floating headers:</strong> enter a comma-separated selection of h1, h2, h3 and h4.</li>
    <li><strong>Stop lists overlapping images:</strong> adjust spacing and list positioning near floating images.</li>
    <li><strong>Clear floats at end of content:</strong> add a clearing element after rendered post content. This works independently of Enable tweaks. Use it only if needed for your theme.</li>
    <li><strong>Turn OFF image captions in editor:</strong> affect caption insertion in the Classic Editor.</li>
    <li><strong>Hide image captions on page load:</strong> hide captions in rendered content without deleting stored post content.</li>
</ul>
<p>Existing responsive classes and the <code>[avir_rnw_clear_float]</code> shortcode remain available when Dynamic size images is enabled.</p>
<p>After changing a tweak, clear page and asset caches. Check left- and right-aligned images with paragraphs, nested lists, headings and captions on desktop and mobile. If you encounter a conflict, turn off one tweak at a time and compare the same post.</p>
HTML
        ),
        'sys_options' => array('Maintenance and troubleshooting', <<<'HTML'
<h3>Back up or transfer settings</h3>
<ol>
    <li>Under <strong>Maintenance</strong>, open <strong>Export or import configuration</strong>.</li>
    <li>Export your settings to a ZIP (or JSON if PHP ZIP support is unavailable). The backup includes both watermark modes and can include the current graphic, up to 2 MB. The graphic is embedded in the backup, not downloaded as a separate image. Save the backup privately.</li>
    <li>To restore or transfer settings, upload a ZIP or supported legacy JSON backup. Leave imported theme-sensitive features disabled unless you have tested them with your theme.</li>
    <li>Select <strong>Validate &amp; Preview Import</strong>, review the changes, then select <strong>Confirm &amp; Import Configuration</strong>.</li>
</ol>
<p>Imports reject unknown future versions and invalid values, retain missing settings and do not use absolute watermark paths from backups. Use <strong>Restore pre-import settings</strong> to undo the last import in the same plugin version while the previous graphic remains available. Keep your own backup as well; the local rollback snapshot does not replace a site backup.</p>
<h3>Update or reset the plugin</h3>
<p>Back up your database and uploads before updating. Use the normal WordPress plugin update process, or install the new ZIP over the existing plugin. Do not uninstall first.</p>
<p><strong>Reset all options</strong> restores default settings. It does not restore image files. Export or back up settings before resetting.</p>
<h3>If saving is temporarily unavailable</h3>
<p>Another update may still be running. Click <strong>Check again</strong> after it finishes. If an update was interrupted, saving becomes available when its database connection closes. Check the saved settings first, then enter any changes again and reselect the logo if necessary. If the message keeps appearing, contact your hosting provider or plugin support. You do not need to reset all options.</p>
<h3>If an image is not processed</h3>
<ul>
    <li>Check the settings page for a storage warning. Your hosting provider can configure a private temporary directory on the same storage as your uploads.</li>
    <li>Check GD support, the enabled features, filename exclusions, size limits and the selected watermark type.</li>
    <li>For text, check that the text is not empty and your server supports the font and style. Try the built-in ASCII bitmap font with a short test phrase if the server font is unavailable.</li>
    <li>Upload a new test image and inspect the full-size file and selected sizes in the Media Library.</li>
</ul>
<h3>If the lightbox or image layout is not working</h3>
<p>Check the lightbox trigger classes, clear your caches and test without another lightbox plugin on a staging site. For responsive image insertion, verify that the post was created through the Classic Editor. Compare the affected layout with the relevant tweak on and off.</p>
<h3>Privacy, deactivation and uninstall</h3>
<p>Settings, new configuration snapshots and optional retained original-image backups are stored in the WordPress database. Image processing runs locally and does not require an external image-processing service. Older releases wrote JSON backups under uploads; verify your backup and restrict public access to any such files.</p>
<p>Deactivation preserves data. Uninstall removes plugin settings and configuration snapshots. Uploaded media, watermark files, retained original-image backups and old backup files remain in place. Discard retained backups individually using AVIR image tools if you no longer need them.</p>
<h3>Get help</h3>
<p>Use the <a href="https://avirmedia.com/support.php" target="_blank" rel="noopener">Avir Media support form</a>. Include your WordPress and PHP versions, editor, theme and the steps needed to reproduce the problem. Do not include passwords or other private credentials.</p>
<p><a href="https://profiles.wordpress.org/avirmedia/#content-plugins" target="_blank" rel="noopener">Explore other AVIR Media plugins</a>.</p>
HTML
        )
    );
    echo '<div class="wrap avir-rnw-guide" id="avir-rnw-guide-top"><h1>'.esc_html__('Setup & User Guide','avir-image-resize-watermark-optimize').'</h1>';
    echo '<p class="avir-rnw-guide-return"><a href="'.esc_url(admin_url('admin.php?page='.AVIR_RNW_ADMIN_PGT_SETTINGS)).'">'.esc_html__('Return to settings','avir-image-resize-watermark-optimize').'</a></p>';
    echo '<nav aria-label="'.esc_attr__('Guide contents','avir-image-resize-watermark-optimize').'"><h2>'.esc_html__('Guide contents','avir-image-resize-watermark-optimize').'</h2><ul>';
    foreach ($sections as $id=>$section) echo '<li><a href="#'.esc_attr($id).'">'.esc_html($section[0]).'</a></li>';
    echo '</ul></nav>';
    foreach ($sections as $id=>$section) {
        echo '<section id="'.esc_attr($id).'" aria-labelledby="'.esc_attr($id.'-title').'"><h2 id="'.esc_attr($id.'-title').'">'.esc_html($section[0]).'</h2>'.wp_kses_post($section[1]).'<p class="avir-rnw-guide-top"><a href="#avir-rnw-guide-top">'.esc_html__('Back to contents','avir-image-resize-watermark-optimize').'</a></p></section>';
    }
    echo '</div>';
}
