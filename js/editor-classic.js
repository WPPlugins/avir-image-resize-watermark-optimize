(function () {
    if (typeof tinymce === 'undefined') return;
    tinymce.PluginManager.add('avir_rnw_tools', function (editor) {
        function tr(text) { return editor.getParam('avir_rnw_tool_label_'+text.replace(/[^a-zA-Z0-9]/g,'_'),text); }
        var buttons = [], widthItems = [], spacingItems = [], alignmentItems = [], lightboxItems = [];
        function selectedImage() {
            var node = editor.selection.getNode();
            return node && node.nodeName === 'IMG' && !editor.dom.getAttrib(node,'data-mce-object') && !editor.dom.getAttrib(node,'data-mce-placeholder') ? node : null;
        }
        function captionOf(img) { return img && editor.dom.getParent(img,'dl.wp-caption,figure.wp-caption'); }
        function tokens(node) { return (editor.dom.getAttrib(node,'class') || '').split(/\s+/).filter(Boolean); }
        function changeClass(node, pattern, value) {
            var classes = tokens(node).filter(function (item) { return !pattern.test(item); });
            if (value) classes.push(value);
            editor.dom.setAttrib(node,'class',classes.join(' '));
        }
        var widthPattern = /^avir-cust(?:-pc-(?:10|20|30|40|50|60|70|80|90|100))?$/;
        var spacingPattern = /^avir-rnw-space-(?:10|20|30|40|60)$/;
        var alignPattern = /^align(?:left|right|center|none)$/;
        function canWidth(img) {
            var enabled = editor.getParam('avir_rnw_dynamic_enabled',false);
            if (!img || (enabled !== true && enabled !== 1 && enabled !== '1' && enabled !== 'true')) return false;
            // Only sizes with existing percentage selectors and a recognized core size class.
            if (!tokens(img).some(function(c){return /^size-(?:medium|large|full)$/.test(c);})) return false;
            var cap = captionOf(img);
            // The legacy caption renderer expects only the AVIR class in its custom class field.
            return !cap || tokens(cap).every(function (c) { return widthPattern.test(c) || alignPattern.test(c) || c === 'wp-caption' || c === 'mceNonEditable'; });
        }
        function canDecorate(img) { return !!img && !captionOf(img); }
        function apply(action) {
            var img = selectedImage();
            if (!img) return;
            editor.undoManager.transact(function () { action(img); });
            editor.nodeChanged();
        }
        function statusItem(text, allowed, active, run) {
            return {text:tr(text),selectable:true,onclick:function(){if(allowed(selectedImage())) run();},onPostRender:function(){buttons.push({control:this,allowed:allowed,active:active}); refresh();}};
        }
        function submenu(text,items,allowed) { return {text:tr(text),menu:items,onPostRender:function(){buttons.push({control:this,allowed:allowed});refresh();}}; }
        function refresh() {
            var img = selectedImage();
            buttons.forEach(function (item) {
                item.control.disabled(!item.allowed(img));
                if (item.active && item.control.active) item.control.active(!!img && item.active(img));
            });
        }
        function insertAfterSelection(html) {
            var node = selectedImage() || editor.selection.getEnd();
            var body = editor.getBody();
            // Insert beside the enclosing top-level block, never inside a link, caption, list or table.
            while (node && node.parentNode && node.parentNode !== body && node !== body) node = node.parentNode;
            editor.undoManager.transact(function () {
                if (node && node !== body && node.parentNode === body) {
                    var newNode = editor.dom.create('div',{'style':html,'aria-hidden':'true'},'&nbsp;');
                    body.insertBefore(newNode,node.nextSibling);
                    editor.selection.select(newNode,true); editor.selection.collapse(false);
                } else {
                    editor.selection.collapse(false);
                    editor.insertContent('<div style="'+html+'" aria-hidden="true">&nbsp;</div>');
                }
            });
            editor.nodeChanged();
        }
        [10,20,30,40,50,60,70,80,90,100].forEach(function (width) {
            var cls = 'avir-cust-pc-'+width;
            widthItems.push(statusItem(width+'%',canWidth,function(img){return tokens(captionOf(img)||img).indexOf(cls)!==-1;},function(){apply(function(img){var cap=captionOf(img); changeClass(cap||img,widthPattern,cls); if(cap) changeClass(img,widthPattern,'avir-cust');});}));
        });
        ['left','center','right','none'].forEach(function (align) {
            alignmentItems.push(statusItem(align.charAt(0).toUpperCase()+align.slice(1),canDecorate,function(img){return tokens(img).indexOf('align'+align)!==-1;},function(){apply(function(img){changeClass(img,alignPattern,'align'+align);});}));
        });
        [0,10,20,30,40,60].forEach(function (space) {
            var cls='avir-rnw-space-'+space;
            spacingItems.push(statusItem(space+' px',canDecorate,function(img){return space?tokens(img).indexOf(cls)!==-1:!tokens(img).some(function(c){return spacingPattern.test(c);});},function(){apply(function(img){changeClass(img,spacingPattern,space?cls:'');});}));
        });
        lightboxItems.push(statusItem('Use site default',canDecorate,function(img){return tokens(img).indexOf('avir-rnw-no-lightbox')===-1;},function(){apply(function(img){changeClass(img,/^avir-rnw-no-lightbox$/,'');});}));
        lightboxItems.push(statusItem('Disable for this image',canDecorate,function(img){return tokens(img).indexOf('avir-rnw-no-lightbox')!==-1;},function(){apply(function(img){changeClass(img,/^avir-rnw-no-lightbox$/,'avir-rnw-no-lightbox');});}));
        function dialog(title,text) {
            // TinyMCE's alert takes HTML; encode all image values before displaying.
            editor.windowManager.alert(editor.dom.encode(tr(title)+'\n'+text).replace(/\n/g,'<br>'));
        }
        var menu = [
            {text:tr('How to use'),onclick:function(){dialog('AVIR Image Tools',tr('Click an image, then choose a formatting option. Responsive widths require Dynamic size images and a medium, large or full-size Media Library image. Captioned images support compatible widths; use the native image controls for other caption formatting. Clear floats and spacers are inserted after the selected content. Use Undo to reverse a change.'));}},
            submenu('Responsive image width',widthItems,canWidth),
            submenu('Image alignment',alignmentItems,canDecorate),
            submenu('Image spacing (top and bottom)',spacingItems,canDecorate),
            submenu('Lightbox behavior',lightboxItems,canDecorate),
            statusItem('Reset AVIR formatting',canDecorate,null,function(){apply(function(img){changeClass(img,widthPattern,''); changeClass(img,spacingPattern,''); changeClass(img,/^avir-rnw-no-lightbox$/,'');});}),
            statusItem('Image properties',function(img){return !!img;},null,function(){var img=selectedImage(), id=tokens(img).filter(function(c){return /^wp-image-\d+$/.test(c);})[0]; dialog('Image properties',tr('Attachment ID:')+' '+(id?id.substring(9):tr('Not available'))+'\n'+tr('Dimensions:')+' '+(img.naturalWidth||img.width)+' x '+(img.naturalHeight||img.height)+' px\n'+tr('ALT text:')+' '+(img.getAttribute('alt')||tr('Not set'))+'\n'+tr('URL:')+' '+(img.getAttribute('src')||''));}),
            {text:tr('Clear floating images after selection'),onclick:function(){insertAfterSelection('clear:both');}},
            {text:tr('Insert vertical spacer after selection'),menu:[10,20,30,40,60].map(function(n){return {text:n+' px',onclick:function(){insertAfterSelection('height:'+n+'px');}};})}
        ];
        editor.addButton('avir_rnw_tools',{type:'menubutton',icon:'image',tooltip:tr('AVIR Image Tools - select an image to adjust formatting'),menu:menu,onPostRender:function(){var control=this; editor.on('NodeChange SelectionChange',refresh); control.on('click',refresh);}});
    });
}());
