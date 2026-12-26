(function (wp) {
    if (!wp || !wp.blocks || !wp.element || !wp.i18n) return;
    var el = wp.element.createElement, __ = wp.i18n.__;
    wp.blocks.registerBlockType('avir-image-tools/clear-float', {
        title: __('AVIR Clear Float', 'avir-image-resize-watermark-optimize'),
        description: __('Start the following content below floating images.', 'avir-image-resize-watermark-optimize'),
        icon: 'editor-break', category: 'widgets',
        supports: { html: false, inserter: window.avirRnwEditorEnabled === true },
        edit: function () { return el('div', {style: {clear: 'both', border: '1px dashed #888', padding: '6px'}}, __('Clear floating images', 'avir-image-resize-watermark-optimize')); },
        save: function () { return el('div', {style: {clear: 'both'}, 'aria-hidden': 'true'}); }
    });
}(window.wp));
