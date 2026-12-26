<?php
if (!defined('ABSPATH') || !defined('WP_UNINSTALL_PLUGIN')) exit;
// Load the option definitions without running the normal plugin bootstrap.
if (!defined('AVIR_RNW_PLUGIN_ROOTPATH')) define('AVIR_RNW_PLUGIN_ROOTPATH', __DIR__.DIRECTORY_SEPARATOR);
require_once AVIR_RNW_PLUGIN_ROOTPATH.'includes/func_definitions.php';
require_once AVIR_RNW_PLUGIN_ROOTPATH.'includes/func_helpers.php';
require_once AVIR_RNW_PLUGIN_ROOTPATH.'includes/func_files.php';
avir_rnw_var_defaults(NULL);
function avir_rnw_uninstall_site() {
    // Remove settings only. Uploaded images, watermark originals and existing backups remain recoverable.
    $defaults=avir_rnw_settings_defaults(4);
    foreach ($defaults['defaults'] as $key=>$value) delete_option($key);
    delete_option('avir_rnw_config_backup');
    delete_option('avir_rnw_safe_defaults_version');
    delete_option('avir_rnw_legacy_migration_notice');
    delete_option('avir_rnw_import_rollback');
    delete_option('avir_rnw_config_import_lock'); // Obsolete pre-1.4.8 marker.
    delete_option('avir_rnw_metadata_schema');
    delete_option('avir_rnw_review_started');
    delete_option('avir_rnw_review_used');
    // Retain private original-image backups and watermark tracking on uninstall so media can be recovered after reinstalling.
}
if (is_multisite()) {
    $avir_rnw_uninstall_offset=0;
    do {
        $avir_rnw_uninstall_ids=get_sites(array('fields'=>'ids','number'=>100,'offset'=>$avir_rnw_uninstall_offset));
        foreach ($avir_rnw_uninstall_ids as $avir_rnw_uninstall_id) { switch_to_blog($avir_rnw_uninstall_id); avir_rnw_uninstall_site(); restore_current_blog(); }
        $avir_rnw_uninstall_offset+=count($avir_rnw_uninstall_ids);
    } while (count($avir_rnw_uninstall_ids)===100);
} else avir_rnw_uninstall_site();
