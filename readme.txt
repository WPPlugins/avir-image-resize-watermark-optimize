=== AVIR Image Watermark, Resize & Optimize ===
Contributors: avirmedia,tracemyip
Tags: watermark, resize images, image optimization, image compression, alt text
Requires at least: 4.9
Tested up to: 7.2
Requires PHP: 7.0
Stable tag: 1.5.1
License: GPLv2
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Automatically add text or logo watermarks, resize and compress images, generate alt text, and improve responsive image presentation.

== Description ==

Prepare images for publication without editing each file by hand. AVIR Image Watermark, Resize & Optimize combines automatic text or logo watermarks, image resizing, JPEG compression, filename cleanup and image alt text with responsive article image presentation. It is designed for publishers, photographers and image-heavy websites that need consistent branding and readable article layouts as part of the same upload and editing workflow.

Choose the features you need. Apply a text or image watermark automatically on upload, process existing Media Library images, or use the responsive image tools independently. All image processing takes place on your own hosting server.

= Image watermarking: text, logo and copyright =

* Add a text watermark, JPEG graphic or transparent PNG logo to new JPEG and PNG uploads. Switch between text and image modes without losing either configuration.
* Customize the font, style, color, relative text height, position, opacity and edge margins. Adjust graphic size and optional enlargement.
* Preview your watermark with current, unsaved settings, including a newly selected logo, on a temporary sample before saving.
* Choose which WordPress image sizes to watermark. Set filename exclusions and image dimension limits.
* Watermark existing images individually in Media Library List view or in batches of up to 20 attachment IDs. Exclude individual images from processing when needed. Recorded file fingerprints help avoid repeat watermarking of unchanged files.

= Image resizing and JPEG compression =

* Automatically resize oversized primary JPEG and PNG images to fit your maximum width and height while preserving their proportions. Smaller images are not enlarged by resizing.
* Adjust JPEG image quality to balance file size and visual detail. Optional interlacing changes how supported images load. WordPress generates additional image sizes; the resize limits apply to the primary image.
* Process new uploads or selected existing images. Review measured file sizes before and after processing in Media Library List view.
* Optionally retain the primary image and its existing JPEG/PNG sizes before processing, up to 8 MB per attachment, so they can be restored later. Processing is skipped when the requested backup cannot be made.

= Image SEO: alt text, titles and clean filenames =

* Normalize filenames on new image uploads by cleaning repeated spaces, underscores, dashes and stray invisible characters. Choose lowercase or preserve original capitalization. Existing filenames and other uploads remain unchanged by this option.
* Generate image titles and alternative text independently from descriptive filenames, retaining the original upload name for metadata even when the stored filename changes.
* Preserve original capitalization, capitalize words or choose lowercase. Add optional alt text prefixes and suffixes. Review generated alt text to ensure it describes the image in context; automatic processing preserves existing nonempty alt text.

= Improve image presentation in posts and pages =

Place images beside text, control responsive image widths and keep article layouts readable on smaller screens. The optional Classic Editor integration provides a compact image tools menu for alignment, spacing, responsive sizing, lightbox exclusion, image details and safe formatting reset where supported. Captioned images have more limited formatting controls. The Block Editor includes a clear-float block.

An optional image lightbox lets visitors click matching images to view them in an overlay. Theme-dependent layout tweaks help reduce list marker overlap around floated images, clear selected headings and manage captions. Preview your theme at desktop and mobile widths before enabling these options across your site.

= Media Library tools and configuration backups =

* Inspect attachment IDs, dimensions and image URLs in Media Library List view.
* Export settings, text watermark and optionally the saved graphic for transfer to another site. Review imports before applying them and restore pre-import settings if needed.
* Optionally restrict browser right-click menus and text selection. These restrictions cannot prevent copying or screenshots.

= Requirements and important information =

Image processing supports JPEG and PNG and requires PHP GD with JPEG and PNG support. For safe atomic image replacement, a private server temporary directory outside the web root must be writable and on the same filesystem as the image files. If unavailable, image processing and restoration cannot replace files safely. The settings interface also requires PHP mbstring. Text font choices depend on server fonts and GD FreeType support; a built-in ASCII bitmap font is available without FreeType. No external image-processing service or account is required. The responsive insertion and caption workflows are designed for the Classic Editor, and layout tweaks depend on your theme.

On a new installation only Media Library information is enabled. Turn on watermarking, resizing, image metadata or presentation tools as needed.

**Keep original images.** Watermarking and resizing change image files. Enable Retain original image files before processing if you want the plugin to keep a recoverable copy within its storage limit. Deactivation does not undo processing. Keep a separate site backup and test on a spare image before processing your existing Media Library.

== Installation ==

1. In WordPress administration, open Plugins > Add New. Install the plugin from the directory, or use Upload Plugin to install the supplied ZIP.
2. Activate the plugin and open AVIR Image Tools in the admin menu.
3. Set your dimensions under Resizing or choose Image / logo or Text under Watermarking. Click Preview watermark to check your current choices if applicable. Select Enable automatic watermarking or Enable resizing, then click Save Options.
4. Upload a test image and inspect the result in Media Library. Open Setup & User Guide for detailed instructions and troubleshooting.

For updates, install the ZIP over the installed plugin. Back up the database and uploads first.


== Frequently Asked Questions ==

= Can I add a text watermark or logo? =

Yes. Select Text under Watermark type and enter up to 150 characters, including a website address if desired. Choose regular, bold, italic or bold italic, along with the font family, color and text height. Click Preview watermark before saving to see the current settings on a sample. New logo uploads and preview graphics are limited to 12 megapixels and 20 MB; your server may set a lower upload limit. The text shrinks to fit the image margins. On very small thumbnails, text that cannot fit is skipped. For a logo or custom design, select Image / logo and upload a JPEG or transparent PNG.

= Will every image size be resized? =

The resize settings apply to the primary image. WordPress generates additional sizes. Use the watermark size tokens to choose which of those files receive the watermark.

= Can I watermark images already in the Media Library? =

Yes. In Media Library List view, open AVIR image tools under the image, or enter the attachment IDs under Image Processing. Back up the files first. Unchanged files watermarked by this release are identified by their recorded fingerprints. Watermarks from earlier releases or other plugins cannot be detected reliably.

= Does activating the plugin change my theme? =

Not on a new installation. Responsive sizing, list spacing, heading and content float clearance, caption changes and lightbox are optional. Enable them one at a time and check the same article on desktop and mobile. Existing installations retain their earlier settings, including automatic content clearance.

= Does the plugin rename existing images? =

No. Normalize image filenames is optional and applies only to new verified image uploads, including supported sideloads. The plugin keeps international letters and offers an option to preserve capitalization. WordPress and other upload filters still apply their filename rules. Existing installations retain filename normalization for images; documents and other files are no longer affected.

= How are image titles and alt text created? =

Under Meta Tagging, enable Generate image titles, Generate ALT text from filenames, or both. Choose Metadata capitalization. For example, Blue-Ceramic-Vase.jpg becomes Blue Ceramic Vase when original capitalization is preserved. The original upload name is retained for metadata even if the stored filename is normalized. Existing nonempty alt text is preserved on automatic processing; an explicit batch operation can replace it. Distinct supplied titles are kept. Regenerating metadata or running a batch does not rewrite the attachment title. Review the generated alt text in context for accessibility. The plugin does not add HTML title attributes to images in articles.

= How do I place responsive images beside text? =

Enable Features and Dynamic size images. With the Classic Editor, choose Add Media, select the image, alignment and size, and insert it. The plugin adds responsive classes. Use Tweaks to adjust list spacing, heading clearance or captions if needed. Preview your theme on desktop and mobile.

= How do I use the image tools icon? =

Under Features, enable AVIR editor tools and save. Open a Classic Editor post, click an image, then open the image icon in the toolbar. The menu shows applicable options and current selections. Responsive width requires Dynamic size images and a medium, large or full-size image. Captioned images support compatible responsive widths; use the native caption controls for other formatting. The spacing and lightbox exclusion options apply to uncaptioned images. Clear floating images and Insert vertical spacer place a new element after the selected content rather than replacing text. Reset AVIR formatting removes the plugin sizing, spacing and lightbox exclusion classes from an uncaptioned image, leaving its WordPress classes and alignment in place. Use Undo to reverse an edit. For the selected image, Image properties shows the attachment ID when available, dimensions, alt text and URL.

= Can I remove a watermark or restore the original image? =

Enable Retain original image files in Image Processing before processing an image. The plugin stores up to 8 MB of existing JPEG/PNG files per attachment in the database and skips processing if the backup cannot be made. Use Media Library List view > AVIR image tools > Restore retained originals. Restoration requires the same file set and path. This restores files as they were before AVIR processing, not images already altered before the backup. Keep an external backup.

= Where are settings and backups stored? =

Settings, configuration snapshots and optional retained originals are stored in the WordPress database. Under Maintenance, open Export or import configuration to download a versioned ZIP (or JSON without PHP ZIP support). It includes the currently saved graphic if selected, up to 2 MB, and settings including both watermark modes. The logo is embedded in the backup and restored on import; it is not a separate image download. The import preview rejects unknown future versions and invalid values, leaves missing settings alone and disables imported theme-sensitive features unless you opt in. Legacy JSON backups cannot recover graphics from old absolute paths. Existing legacy backup files and uploaded images are retained. Uninstall removes settings and database snapshots. It does not delete uploaded media, watermark files, retained original-image backups or old backup files. Discard retained originals individually in AVIR image tools if you no longer need them. Restrict access to legacy JSON backups under uploads.

= Where can I get help? =

Open AVIR Image Tools > Setup & User Guide. For additional help, use the [Avir Media support form](https://avirmedia.com/support.php).

== Screenshots ==

1. Automatic image resizing with maximum width and height settings.
2. Image and logo watermark settings for choosing a graphic, position and relative size.
3. Watermark size, optional enlargement, edge margin and opacity controls.
4. Generate image alt text from filenames with optional prefixes and suffixes.
5. JPEG image quality, interlacing and batch processing of existing images by Media Library ID.
6. Media Library information, image lightbox, responsive image sizing and right-click options.
7. Image presentation tweaks for floated images, overlapping lists and image captions.
8. Maintenance settings for restoring the plugin options to their defaults.
9. Media Library List view showing the attachment ID, image dimensions, file size and URL.
10. Expanded Media Info column showing the dimensions, file sizes and links for generated image sizes.

== Changelog ==

= 1.5.1 =
* Address the initial WordPress.org review: validate configuration imports before staging, protect temporary files, escape generated image attributes, and use a prefixed clear-float shortcode.
* Remove private-site migration and review prompts from the public release. Keep the plugin independent of other installed plugins. Directory-only assets are supplied separately.
* Keep existing saved watermarks and responsive layout classes. New plugin-owned files use the current uploads directory.

= 1.5.0 =
* Improved WordPress coding standards compliance, input validation, output escaping and translation support.
* Preserved automatic settings recovery, media protection, existing image presentation styles and lightbox behavior.
* Removed unused legacy debugging and file-writing code.

= 1.4.9 =
* Improve the plugin listing and setup guidance for watermarking, image resizing, JPEG compression, image SEO and responsive presentation.
* Display the Setup & User Guide on a white background without changing article layouts or the editor styles.

= 1.4.8 =
* Recover interrupted settings saves automatically when the database connection closes. Show a Check again button when another update is running, without resetting saved settings or interrupting active work.
* Use clearer settings and upload messages, with technical details kept in the server log. Protect settings reads and exports from overlapping changes.

= 1.4.7 =
* Show actionable errors instead of a blank settings page for rejected or incomplete submissions. Report upload errors and log unexpected PHP failures with the failed settings step.
* Save graphic watermarks without generating the resized cache during the settings request. The cache is created as needed during image processing. Preserve existing graphics on upload failure and use the same size limits for new graphics as the preview.

= 1.4.6 =
* Fixed a recursive upload-directory lookup that could cause an HTTP 500 error when saving a new graphic watermark. Existing settings and watermark storage paths remain unchanged.

= 1.4.5 =
* Preview current graphic or text watermark settings without saving, including a newly selected logo. Render on a temporary sample without writing a watermark cache.
* Replace the Classic Editor text menu with a compact image icon, contextual formatting controls, help and native undo support. Reuse responsive classes and leave existing layout stylesheets unchanged.
* Add filename cleanup for repeated separators, smart quotes and stray invisible characters. Optionally preserve filename capitalization. Include the setting in configuration backups.

= 1.4.4 =
* Add version-aware configuration export and import with graphic transfer, a review step, safe layout defaults and a pre-import rollback snapshot.
* Preserve upload filename capitalization for metadata. Add separate title and alt text controls, spacing options and optional video still suffix cleanup.
* Retain the selected settings tab after saving and add feature discovery and an animated settings loader.
* Add optional private original-file backups and restoration, per-image processing exclusions, individual processing and duplicate-watermark protection for recorded files.
* Add optional Classic Editor formatting controls and a clear-float block for the Block Editor. Keep the existing responsive image layout rules.
* Make Media Library information independent of the Features master switch. Add an occasional, dismissible review invitation on the settings page.

= 1.4.3 =
* Adopt the AVIR Image Watermark, Resize & Optimize name and AVIR Image Tools menu.
* Add a guarded migration from the previous plugin folder while retaining existing settings and uploads paths.
* Make image filename normalization and automatic content float clearance optional; disable both on fresh installations.
* Enable Media Library information only by default and add guidance for testing theme-dependent features individually.
* Preview saved text and graphic watermarks without processing Media Library images.

= 1.4.2 =
* Add native text watermarks with a choice of font family, style, color and relative text height. Keep existing graphic watermark settings when switching types.
* Generate title-case alternative text from filenames and normalize default Media Library titles for new uploads without replacing distinct custom titles.

= 1.4.1 =
* Restrict image and watermark file operations to the site's uploads directory and verify batch processing permissions.
* Keep the previous watermark if a replacement upload fails. Use temporary files when writing processed images.
* Generate layout CSS from saved settings without rewriting the original stylesheet files.
* Store new settings snapshots in the database and preserve existing media on uninstall.
* Add the built-in setup guide and revise the repository documentation.
* Adopt three-part version numbering without lowering the upgrade version.

= Ver. 1.04 =
* Compliance modifications
* PHP 8.2 compatibility adjustments

= Ver. 1.03 =
* Compliance modifications
* Minor improvements on the processing end
* PHP PHP 8.3.2 version compatibility

= Ver. 1.01 =
* Corrected filesize attributes rescanning for additional image sizes
* Verified PHP version compatibility

= Ver. 1.00 =
* Initial stable release
