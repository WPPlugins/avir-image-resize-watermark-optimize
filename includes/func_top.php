<?php
if (!defined('ABSPATH')) 			exit('EX06142370045');
if (!defined('AVIR_RNW_PR')) define('AVIR_RNW_PR','avir_');
if (!function_exists('avir_rnw_ucfirst')) {
	function avir_rnw_ucfirst($str) {
		$pattern='/<[^>]*>(*SKIP)(*F)|\p{L}/u';
		$result=preg_replace_callback($pattern, function($matches) {
			return function_exists('mb_strtoupper') ? mb_strtoupper($matches[0]) : strtoupper($matches[0]);
		}, $str, 1);
		return $result;
	}	
}
if (!function_exists('avir_rnw_ucwords')) {
	function avir_rnw_ucwords($v) {
		return function_exists('mb_convert_case') ? mb_convert_case($v,MB_CASE_TITLE,'UTF-8') : ucwords($v);
	}
}

// =========================================   Inclusions  =========================================== //
$avir_rnw_includes=array(	'legacy-labels'=>'includes',		'func_definitions'=>'includes',	'func_helpers'=>'includes',
			'text-watermark'=>'includes', 'preview'=>'includes', 'config-transfer'=>'includes', 'release-tools'=>'includes', 'media-safety'=>'includes', 'func_forms'=>'includes',	'func_files'=>'includes',		'settings'=>'pages', 'guide'=>'pages');
foreach ($avir_rnw_includes as $avir_rnw_include_name=>$avir_rnw_include_dir) require_once(AVIR_RNW_PLUGIN_ROOTPATH.$avir_rnw_include_dir.DIRECTORY_SEPARATOR.$avir_rnw_include_name.'.php');
unset($avir_rnw_includes,$avir_rnw_include_name,$avir_rnw_include_dir);

// Key constants and var
avir_rnw_var_defaults(NULL); $avir_usr_alerts=array();
?>