=== AVIR Image Watermark, Resize & Optimize ===
Contributors: avirmedia,tracemyip
Tags: watermark, resize images, image optimization, image compression, alt text
Requires at least: 4.9
Tested up to: 7.2
Requires PHP: 7.0
Stable tag: 1.5.2
License: GPLv2
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Automatically add text or logo watermarks, resize and compress images, generate alt text, and improve responsive image presentation.

== Description ==

AVIR Image Watermark, Resize & Optimize prepares images on your server: automatically add watermarks, resize uploads, compress JPEGs, normalize filenames and generate image titles and alt text. Process new or existing Media Library images.

= Text and logo watermarking =

Brand JPEG and PNG images with a logo or text watermark. Preview before applying and choose which sizes to process.

= Image resizing and JPEG compression =

Set maximum image dimensions and JPEG compression quality without stretching images. Optionally retain originals.

= Image SEO and filenames =

Generate titles and alt text from filenames with optional capitalization, prefixes and suffixes. Clean uploaded filenames.

= Image presentation =

Place responsive images beside text in the Classic Editor. Adjust formatting, lightbox and layout tweaks.

== Usage Guide ==

Open **AVIR Image Tools** in WordPress. Only Media Library information is enabled on fresh installations. Test each feature on a spare image.

**Keep original images:** Resizing, compression and watermarking change files. Back them up and optionally enable Retain original image files first.

= Automatically resize large images and compress JPEGs =

1. Open Resizing and select Enable resizing.
2. Set Maximum width and Maximum height in pixels. For example, 1920 by 1920 fits oversized landscapes or portraits within those limits while preserving proportions. Smaller images are not enlarged.
3. Under Image Processing, set Image quality for JPEG compression. Lower quality can reduce file size and detail. Interlacing changes how supported images load.
4. Click Save Options, upload a test JPEG or PNG and check its dimensions, quality and file size.

Limits apply to the primary image, not all WordPress-generated sizes.

= Automatically watermark images with a logo or text =

Open Watermarking and choose a Watermark type to apply your logo, copyright notice or website address.

**Image or logo watermark**

1. Select Image / logo. Choose a JPEG or transparent PNG under Watermark image.
2. Set relative size. Enable Watermark upscale to enlarge a small graphic.

**Text watermark**

1. Select Text and enter up to 150 characters.
2. Choose font, style, color and text height. Text shrinks to fit margins or is skipped if it cannot fit.

**Preview and enable automatic watermarking**

1. Choose a position, edge margin and opacity for the watermark.
2. Under Image Processing, choose size tokens to watermark (`all` includes all sizes).
3. Click Preview watermark to check unsaved settings.
4. Enable automatic watermarking, save and test a new upload. Check the selected sizes.

Only the selected type is applied; switching modes keeps both configurations. Existing watermarks remain. New logos and previews: 12 megapixels and 20 MB maximum (server limits may be lower).

= Generate image alt text and titles from filenames =

Descriptive alt text supports accessibility and provides context for image search. Generate metadata from the original upload filename.

1. Use descriptive filenames. Blue-Ceramic-Vase.jpg can become Blue Ceramic Vase.
2. Under Meta Tagging, enable Generate image titles, Generate ALT text from filenames or both.
3. Choose Metadata capitalization and optional prefixes or suffixes. Remove video still suffixes cleans recognized trailing video timecodes and still identifiers.
4. Save, upload an image and review its Title and Alternative Text. Edit alt text for context.

= Normalize image filenames on upload =

Under Meta Tagging, enable Normalize image filenames to clean repeated spaces, underscores, dashes, smart quotes and invisible characters. Select Preserve filename capitalization to keep letter case. Save and test an upload.

Filename cleanup is independent of metadata generation. Existing files and non-image uploads are unaffected; other upload filters still apply.

= Batch resize, compress or watermark existing images =

1. Back up originals and configure processing options.
2. In Features, enable Show media ID data and save.
3. Find attachment IDs in Media Library List view.
4. Under Image Processing, enter up to 20 comma-separated IDs in Image IDs to process. Save and inspect a small batch.

Use AVIR image tools in List view to process single images and inspect measured file sizes. Unchanged files with recorded watermark fingerprints are skipped on repeat watermarking; older or externally changed images may receive another watermark.

= Control processing and restore original image files =

Under Image Processing, set filename exclusions or size limits. AVIR processing exclusion skips individual attachments.

Enable Retain original image files before processing to store up to 8 MB of JPEG/PNG files per attachment in the database. AVIR skips processing if the required backup fails. In Media Library List view, use AVIR image tools > Restore retained originals. The file set and path must match. Files are restored to their pre-AVIR state, not necessarily before WordPress resized them.

= Insert responsive images and control article layout =

1. In Features, select Enable features and Dynamic size images.
2. In the Classic Editor, choose image, alignment and size through Add Media.
3. Enable AVIR editor tools to adjust width, alignment, spacing and lightbox options via the toolbar icon. Responsive widths require Dynamic size images and a medium, large or full-size image.

Use native caption controls; Undo reverses edits. In the Block Editor, use the AVIR Clear Float block. Select Enable tweaks to adjust floated headings, overlapping lists and captions. Preview on desktop and mobile.

= Enable an image lightbox =

Under Features, select Image lightbox and save. Matching images open in a lightbox overlay when clicked (default class fragment: `wp-image-`).

= Back up or transfer plugin settings =

Under Maintenance > Export or import configuration, export a ZIP (JSON without PHP ZIP support) with settings and an optional embedded logo up to 2 MB. Upload a backup, select Validate & Preview Import, review changes, and select Confirm & Import Configuration. Test imported theme-sensitive settings before enabling them. Restore pre-import settings can undo the last import in the same version if the previous graphic is available.

= Complete documentation =

For complete instructions and troubleshooting, open **AVIR Image Tools > Setup & User Guide**. Select Detailed instructions in settings to jump to the relevant guide section.

== Installation ==

1. In WordPress, go to Plugins > Add New. Search for AVIR Image Watermark, Resize & Optimize or use Upload Plugin.
2. Activate the plugin and open AVIR Image Tools in the admin menu.
3. Follow the Usage Guide and click Save Options.
4. Test with a spare image before processing important media.

Before updating, back up your database and uploads. Update normally through WordPress or install the new ZIP over the existing plugin without uninstalling.

== Frequently Asked Questions ==

= What are the requirements? =

WordPress 4.9+, PHP 7.0+, PHP mbstring and GD with JPEG/PNG support. Safe file replacement requires a writable private temporary directory outside the web root, on the uploads filesystem. Text fonts depend on GD FreeType and installed fonts; an ASCII bitmap font works without FreeType. No external service or account is needed.

= Will image titles or alt text be overwritten? =

Distinct supplied titles and existing attachment titles are kept. Automatic processing preserves nonempty alt text; explicit batches can replace it. AVIR does not add HTML title attributes to article images.

= Does the plugin change my theme on activation? =

Presentation tools are optional and theme-dependent. Existing installations retain saved settings. Right-click restrictions cannot prevent downloading or screenshots.

= Where are my data and backups stored? =

Settings, snapshots and retained originals use database storage. Deactivation preserves data. Uninstall removes settings and snapshots but keeps media, watermark files, retained originals and old backups. Restrict access to legacy JSON backups under uploads. Discard retained backups via AVIR image tools.

= Where can I get support? =

Use the [Avir Media support form](https://avirmedia.com/support.php).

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

= 1.5.2 =
* Add a compact user manual to the WordPress.org listing.
* Improve the built-in Setup & User Guide with larger text, clear sections and step-by-step instructions.
* Update the WordPress.org banner branding without changing plugin functionality.

See changelog.txt in the plugin for the full release history.
