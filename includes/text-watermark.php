<?php
if (!defined('ABSPATH')) exit;

/** Fixed local font candidates. Never accept a filename or URL from a setting. */
function avir_rnw_text_fonts($family, $style) {
    if (!in_array($family,array('sans','serif','mono'),true) || !in_array($style,array('regular','bold','italic','bolditalic'),true)) return '';
    if (!function_exists('imagettfbbox') || !function_exists('imagettftext')) return '';
    $suffix=array('regular'=>'Regular','bold'=>'Bold','italic'=>'Italic','bolditalic'=>'BoldItalic');
    $lib=array('sans'=>'LiberationSans','serif'=>'LiberationSerif','mono'=>'LiberationMono');
    $dej=array('sans'=>'DejaVuSans','serif'=>'DejaVuSerif','mono'=>'DejaVuSansMono');
    $ds=array('regular'=>'','bold'=>'-Bold','italic'=>$family==='serif'?'-Italic':'-Oblique','bolditalic'=>$family==='serif'?'-BoldItalic':'-BoldOblique');
    $win=array('sans'=>array('arial','arialbd','ariali','arialbi'),'serif'=>array('times','timesbd','timesi','timesbi'),'mono'=>array('cour','courbd','couri','courbi'));
    $idx=array_search($style,array('regular','bold','italic','bolditalic'),true);
    $files=array(
        '/usr/share/fonts/truetype/liberation2/'.$lib[$family].'-'.$suffix[$style].'.ttf',
        '/usr/share/fonts/truetype/liberation/'.$lib[$family].'-'.$suffix[$style].'.ttf',
        '/usr/share/fonts/truetype/dejavu/'.$dej[$family].$ds[$style].'.ttf',
        '/usr/share/fonts/dejavu/'.$dej[$family].$ds[$style].'.ttf',
        '/usr/share/fonts/liberation/'.$lib[$family].'-'.$suffix[$style].'.ttf',
        'C:/Windows/Fonts/'.$win[$family][$idx].'.ttf'
    );
    foreach ($files as $file) if (is_file($file) && is_readable($file)) return $file;
    return '';
}

function avir_rnw_text_options() {
    $raw=get_option('avir_rnw_text_watermark',array());
    $settings=array_merge(avir_rnw_text_defaults(),is_array($raw)?array_intersect_key($raw,avir_rnw_text_defaults()):array());
    $valid=avir_rnw_validate_text_options(array_map(function($v){return is_scalar($v)?(string)$v:null;},$settings));
    if ($valid) return $valid;
    // Do not fall back to the saved graphic when text settings are invalid.
    $fallback=avir_rnw_text_defaults();
    if ($settings['mode']==='text') $fallback['mode']='text';
    return $fallback;
}

/** A scalar-only, bounded settings payload; returned values are safe to persist. */
function avir_rnw_validate_text_options($input) {
    $out=avir_rnw_text_defaults();
    foreach ($out as $key=>$default) {
        if (!isset($input[$key]) || !is_string($input[$key])) return false;
    }
    if (!in_array($input['mode'],array('image','text'),true) || !in_array($input['font'],array('sans','serif','mono','bitmap'),true) || !in_array($input['style'],array('regular','bold','italic','bolditalic'),true)) return false;
    if (!preg_match('/\A[0-9]{1,2}\z/D',$input['size']) || (int)$input['size']<1 || (int)$input['size']>20 || !preg_match('/\A#[0-9a-fA-F]{6}\z/D',$input['color'])) return false;
    if (strlen($input['text'])>600 || !preg_match('//u',$input['text'])) return false;
    $text=trim(preg_replace('/\s+/u',' ',wp_strip_all_tags($input['text'])));
    if (preg_match('/[\x00-\x1F\x7F]/',$text) || preg_match_all('/./us',$text,$unused)>150) return false;
    $out=array('mode'=>$input['mode'],'text'=>$text,'font'=>$input['font'],'style'=>$input['style'],'size'=>(int)$input['size'],'color'=>strtolower($input['color']));
    return $out;
}

function avir_rnw_text_font_usable($settings) {
    if ($settings['font']==='bitmap' || ($settings['font']==='sans' && !avir_rnw_text_fonts('sans',$settings['style']))) {
        return function_exists('imagestring') && !preg_match('/[^\x20-\x7E]/',$settings['text']);
    }
    return avir_rnw_text_fonts($settings['font'],$settings['style'])!=='';
}

function avir_rnw_text_canvas($width,$height) {
    $canvas=imagecreatetruecolor($width,$height);
    if (!avir_rnw_is_image_resource($canvas)) return false;
    imagealphablending($canvas,false);
    imagesavealpha($canvas,true);
    imagefill($canvas,0,0,imagecolorallocatealpha($canvas,0,0,0,127));
    return $canvas;
}

/** Render on a transparent overlay, fitting long text within the existing edge margins. */
function avir_rnw_text_overlay($image,$settings,$position,$margin,$opacity) {
    if (!avir_rnw_is_image_resource($image) || !function_exists('imagecreatetruecolor') || !is_array($settings)) return false;
    $settings=avir_rnw_validate_text_options(array_map(function($v){return is_scalar($v)?(string)$v:'';},$settings));
    if (!$settings || $settings['text']==='' || !avir_rnw_text_font_usable($settings) || !in_array($position,array('TL','TR','CN','BL','BR'),true)) return false;
    $w=imagesx($image); $h=imagesy($image);
    $margin=max(0,min(10,(int)$margin)); $opacity=max(0,min(100,(int)$opacity));
    if (!$opacity) return false;
    $mx=(int)floor($w*$margin/100); $my=(int)floor($h*$margin/100);
    $avail_w=$w-2*$mx; $avail_h=$h-2*$my;
    $target=min(512,$avail_h,max(1,(int)round($h*$settings['size']/100)));
    if ($avail_w<4 || $target<4) return false;
    $rgb=sscanf($settings['color'],'#%02x%02x%02x');
    $alpha=(int)round(127*(100-$opacity)/100);
    $font=avir_rnw_text_fonts($settings['font'],$settings['style']);
    if ($font) {
        // Measure a bounded reference size, then fit both dimensions. No external font downloads.
        $point=32; $box=imagettfbbox($point,0,$font,$settings['text']);
        if (!$box) return false;
        $bw=max($box[0],$box[2],$box[4],$box[6])-min($box[0],$box[2],$box[4],$box[6]);
        $bh=max($box[1],$box[3],$box[5],$box[7])-min($box[1],$box[3],$box[5],$box[7]);
        if (!$bw || !$bh) return false;
        $point=min(512,$point*min(($avail_w-2)/$bw,($target-2)/$bh));
        // Font hinting can make the measured size slightly larger after scaling.
        for ($attempt=0;$attempt<8;$attempt++) {
            if ($point<1) return false;
            $box=imagettfbbox($point,0,$font,$settings['text']);
            if (!$box) return false;
            $left=min($box[0],$box[2],$box[4],$box[6]); $top=min($box[1],$box[3],$box[5],$box[7]);
            $ow=max($box[0],$box[2],$box[4],$box[6])-$left+2;
            $oh=max($box[1],$box[3],$box[5],$box[7])-$top+2;
            if ($ow<=$avail_w && $oh<=$target) break;
            $point*=0.9;
        }
        if ($ow>$avail_w || $oh>$target || $oh<4) return false;
        $overlay=avir_rnw_text_canvas($ow,$oh);
        if (!$overlay) return false;
        $color=imagecolorallocatealpha($overlay,$rgb[0],$rgb[1],$rgb[2],$alpha);
        if (!imagettftext($overlay,$point,0,1-$left,1-$top,$color,$font,$settings['text'])) { imagedestroy($overlay); return false; }
    } else {
        // GD's portable bitmap font supports ASCII URLs even on hosts without FreeType/fonts.
        $bold=strpos($settings['style'],'bold')!==false; $italic=strpos($settings['style'],'italic')!==false;
        $fw=imagefontwidth(5); $fh=imagefontheight(5); $basew=$fw*strlen($settings['text'])+($bold?1:0);
        $slant=$italic?(int)ceil($fh/4):0;
        $base=avir_rnw_text_canvas($basew,$fh); if (!$base) return false;
        $color=imagecolorallocatealpha($base,$rgb[0],$rgb[1],$rgb[2],$alpha);
        imagestring($base,5,0,0,$settings['text'],$color);
        if ($bold) imagestring($base,5,1,0,$settings['text'],$color);
        if ($slant) {
            $sloped=avir_rnw_text_canvas($basew+$slant,$fh);
            if (!$sloped) { imagedestroy($base); return false; }
            for ($y=0;$y<$fh;$y++) imagecopy($sloped,$base,(int)floor(($fh-1-$y)/4),$y,0,$y,$basew,1);
            imagedestroy($base); $base=$sloped;
        }
        $ratio=min($target/$fh,$avail_w/($basew+$slant));
        $ow=max(1,(int)floor(($basew+$slant)*$ratio)); $oh=max(1,(int)floor($fh*$ratio));
        if ($oh<4) { imagedestroy($base); return false; }
        $overlay=avir_rnw_text_canvas($ow,$oh);
        if (!$overlay) { imagedestroy($base); return false; }
        imagecopyresampled($overlay,$base,0,0,0,0,$ow,$oh,imagesx($base),imagesy($base)); imagedestroy($base);
    }
    $x=$position==='CN'?(int)floor(($w-$ow)/2):(substr($position,1)==='R'?$w-$mx-$ow:$mx);
    $y=$position==='CN'?(int)floor(($h-$oh)/2):(substr($position,0,1)==='B'?$h-$my-$oh:$my);
    if (!imageistruecolor($image) && !imagepalettetotruecolor($image)) { imagedestroy($overlay); return false; }
    imagealphablending($image,true); imagesavealpha($image,true);
    $ok=imagecopy($image,$overlay,$x,$y,0,0,$ow,$oh);
    imagedestroy($overlay);
    return $ok;
}

/** Normalize a filename without changing the underlying filename. */
function avir_rnw_filename_label($name,$strip_scaled=true) {
    if ($strip_scaled) $name=preg_replace('/-scaled$/i','',$name);
    if (get_option('avir_metadata_strip_video_suffix')) $name=preg_replace('/\.(?:mp4|mov|mkv|webm|avi)(?:[._ -]+[0-9]{1,3}){3,4}[._ -]+still[._ -]*[0-9]+$/iD','',$name);
    $name=str_replace('_',' ',$name);
    // Keep explicit separators and technical identifiers such as 027-CH05.
    $name=preg_replace('/(?<=\p{L})-(?=\p{L})/u',' ',$name);
    $name=trim(preg_replace('/\s+/u',' ',$name));
    $case=get_option('avir_metadata_case','preserve');
    if ($case==='title') $name=preg_replace_callback('/\p{L}[\p{L}\p{M}]*/u',function($m){return avir_rnw_ucfirst($m[0]);},$name);
    elseif ($case==='lower') $name=function_exists('mb_strtolower')?mb_strtolower($name,'UTF-8'):strtolower($name);
    return sanitize_text_field($name);
}

/** Only change core-generated titles on new image attachments. Never rewrite article markup. */
function avir_rnw_filename_attachment_title($id) {
    if (!get_option('avir_title_from_filename',get_option('avir_alt_from_filename')) || !wp_attachment_is_image($id)) return;
    $path=get_attached_file($id);
    if (!avir_rnw_is_local_file($path) || !wp_get_image_mime($path)) return;
    $raw=pathinfo($path,PATHINFO_FILENAME);
    $source=avir_rnw_metadata_source($id,$raw);
    $post=get_post($id); if (!$post) return;
    $title=(string)$post->post_title;
    $plain=trim(str_replace(array('-','_'),' ',$raw));
    $source_plain=trim(str_replace(array('-','_'),' ',$source));
    $title_stem=pathinfo(sanitize_file_name($title.'.'.pathinfo($path,PATHINFO_EXTENSION)),PATHINFO_FILENAME);
    if ($title!=='' && strcasecmp($title,$raw)!==0 && strcasecmp($title,$plain)!==0 && strcasecmp($title,$source)!==0 && strcasecmp($title,$source_plain)!==0 && strcasecmp($title_stem,$raw)!==0 && !preg_match('/\A'.preg_quote($title_stem,'/').'-[0-9]+\z/iD',$raw)) return;
    $new=avir_rnw_filename_label($source,false);
    if ($new!=='' && $new!==$title) wp_update_post(array('ID'=>$id,'post_title'=>wp_slash($new)));
}

/** Render the new fields using the existing settings table, without changing layout CSS. */
function avir_rnw_text_form_rows($draft=null) {
    $s=is_array($draft)?$draft:avir_rnw_text_options();
    $mode='<select id="avir_rnw_wm_mode" name="avir_rnw_wm_mode"><option value="image" '.selected($s['mode'],'image',false).'>'.esc_html__('Image / logo','avir-image-resize-watermark-optimize').'</option><option value="text" '.selected($s['mode'],'text',false).'>'.esc_html__('Text','avir-image-resize-watermark-optimize').'</option></select>';
    $fields='<p><label for="avir_rnw_wm_text">'.esc_html__('Watermark text','avir-image-resize-watermark-optimize').'</label><br><input type="text" class="large-text" id="avir_rnw_wm_text" name="avir_rnw_wm_text" maxlength="150" value="'.esc_attr($s['text']).'" aria-describedby="avir-rnw-text-help"></p>';
    $fields.='<p id="avir-rnw-text-help" class="description">'.esc_html__('Up to 150 characters. Enter a name, copyright notice or website address. Shorter text stays more readable on small images.','avir-image-resize-watermark-optimize').'</p>';
    $fields.='<p><label for="avir_rnw_wm_font">'.esc_html__('Font family','avir-image-resize-watermark-optimize').'</label> <select id="avir_rnw_wm_font" name="avir_rnw_wm_font">';
    $fonts=array('sans'=>__('Sans-serif (automatic fallback)','avir-image-resize-watermark-optimize'),'serif'=>__('Serif (server font)','avir-image-resize-watermark-optimize'),'mono'=>__('Monospace (server font)','avir-image-resize-watermark-optimize'),'bitmap'=>__('Built-in bitmap (ASCII)','avir-image-resize-watermark-optimize'));
    foreach ($fonts as $key=>$label) $fields.='<option value="'.esc_attr($key).'" '.selected($s['font'],$key,false).'>'.esc_html($label).'</option>';
    $fields.='</select></p><p><label for="avir_rnw_wm_style">'.esc_html__('Font style','avir-image-resize-watermark-optimize').'</label> <select id="avir_rnw_wm_style" name="avir_rnw_wm_style">';
    foreach (array('regular'=>__('Regular','avir-image-resize-watermark-optimize'),'bold'=>__('Bold','avir-image-resize-watermark-optimize'),'italic'=>__('Italic','avir-image-resize-watermark-optimize'),'bolditalic'=>__('Bold italic','avir-image-resize-watermark-optimize')) as $key=>$label) $fields.='<option value="'.esc_attr($key).'" '.selected($s['style'],$key,false).'>'.esc_html($label).'</option>';
    $fields.='</select></p><p><label for="avir_rnw_wm_size">'.esc_html__('Text height','avir-image-resize-watermark-optimize').'</label> <input type="number" class="small-text" id="avir_rnw_wm_size" name="avir_rnw_wm_size" min="1" max="20" step="1" value="'.esc_attr($s['size']).'"> %</p>';
    $fields.='<p><label for="avir_rnw_wm_color">'.esc_html__('Text color','avir-image-resize-watermark-optimize').'</label> <input type="color" id="avir_rnw_wm_color" name="avir_rnw_wm_color" value="'.esc_attr($s['color']).'"></p>';
    $fields.='<p class="description">'.esc_html__('Text height is a percentage of image height, up to 512 pixels before resizing. Long text is reduced to fit the margins. If the text cannot fit at a usable size, the watermark is skipped. Position, margin and opacity apply to both watermark types.','avir-image-resize-watermark-optimize').'</p>';
    $fields.='<p class="description">'.esc_html__('Font faces depend on your server. Serif and monospace require GD FreeType and an installed font in the chosen style. Sans-serif uses a portable ASCII bitmap font when no matching server font is available. Check the result on a test upload.','avir-image-resize-watermark-optimize').'</p>';
    if ($s['mode']==='text' && !avir_rnw_text_font_usable($s)) $fields.='<p class="notice notice-warning inline">'.esc_html__('The saved font or text is not supported on this server. Text watermarking is skipped until you choose a supported font and text.','avir-image-resize-watermark-optimize').'</p>';
    return array(
        'watermark_mode'=>array('label'=>'<label for="avir_rnw_wm_mode">'.esc_html__('Watermark type','avir-image-resize-watermark-optimize').'</label>','input'=>$mode,'check_alert'=>'','notes'=>'<p class="description">'.esc_html__('Switching type keeps your saved logo and text settings. Enable watermark to apply the selected type.','avir-image-resize-watermark-optimize').'</p>'),
        'watermark_text_settings'=>array('label'=>'<label for="avir_rnw_wm_text">'.esc_html__('Text watermark settings','avir-image-resize-watermark-optimize').'</label>','input'=>$fields,'check_alert'=>'','notes'=>'')
    );
}
