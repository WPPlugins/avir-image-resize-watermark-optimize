/* Only the watermark settings rows are affected. Keep inactive values in the form. */
document.addEventListener('DOMContentLoaded', function () {
    var mode = document.getElementById('avir_rnw_wm_mode');
    if (!mode) return;
    function showRow(fieldId, visible) {
        var field = document.getElementById(fieldId);
        var row = field && field.closest('tr');
        if (row) row.hidden = !visible;
    }
    function sync() {
        var text = mode.value === 'text';
        showRow('avir_rnw_wm_text', text);
        showRow('add-img', !text);
        showRow('watermark_percentage', !text);
        showRow('watermark_upscale', !text);
    }
    mode.addEventListener('change', sync);
    sync();
});

/* Keep independent options and the read-only preview visibly available when master switches are off. */
document.addEventListener('DOMContentLoaded', function () {
    ['normalize_image_filenames', 'rnw_filename_keep_case', 'tweaks_content_clearance'].forEach(function (id) {
        var field = document.getElementById(id);
        var row = field && field.closest('tr');
        if (row) row.style.opacity = '1';
    });
    var preview = document.getElementById("avir-rnw-preview");
    if (preview && preview.closest('tr')) preview.closest('tr').style.opacity = '1';
});

/* Preview only the current watermark controls; never submit the settings form. */
document.addEventListener('DOMContentLoaded', function () {
    var button = document.getElementById('avir-rnw-preview');
    if (!button) return;
    var image = document.getElementById('avir-rnw-preview-image');
    var status = document.getElementById('avir-rnw-preview-status');
    var spinner = document.getElementById('avir-rnw-preview-spinner');
    var objectUrl = null, revision = 0;
    var fields = ['avir_rnw_wm_mode','avir_rnw_wm_text','avir_rnw_wm_font','avir_rnw_wm_style','avir_rnw_wm_size','avir_rnw_wm_color','watermark_position','watermark_percentage','watermark_margin','watermark_transparency','watermark_upscale','delete-wtm'];
    function clearPreview() {
        image.hidden = true;
        image.style.display = 'none';
        image.removeAttribute('src');
        if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
    }
    function invalidate() {
        revision++;
        if (objectUrl || button.disabled) { clearPreview(); status.textContent = button.getAttribute('data-stale'); }
    }
    fields.concat(['add-img']).forEach(function(id) {
        var field = document.getElementById(id);
        if (field) { field.addEventListener('change',invalidate); field.addEventListener('input',invalidate); }
    });
    var remove = document.querySelector('#watermark_block .delete');
    if (remove) remove.addEventListener('click',invalidate);
    button.addEventListener('click', function () {
        if (button.disabled) return;
        clearPreview();
        var requestRevision = revision;
        var data = new FormData();
        data.append('action','avir_rnw_v143_preview');
        data.append('_wpnonce',button.getAttribute('data-nonce'));
        fields.forEach(function (id) {
            var field = document.getElementById(id);
            if (field) data.append(field.name, field.type === 'checkbox' ? (field.checked ? '1' : '0') : field.value);
        });
        var graphic = document.getElementById('add-img');
        if (document.getElementById('avir_rnw_wm_mode').value === 'image' && graphic && graphic.files.length) data.append('wm_img',graphic.files[0]);
        button.disabled = true;
        spinner.classList.add('is-active');
        status.textContent = button.getAttribute('data-loading');
        fetch(button.getAttribute('data-url'), {method:'POST',credentials:'same-origin',body:data}).then(function (response) {
            var type = response.headers.get('Content-Type') || '';
            if (response.ok && type.indexOf('image/png') === 0) return response.blob();
            if (type.indexOf('text/plain') === 0) return response.text().then(function (message) { throw new Error(message.slice(0,500)); });
            throw new Error(button.getAttribute('data-error'));
        }).then(function (blob) {
            if (requestRevision !== revision) return;
            objectUrl = URL.createObjectURL(blob);
            image.src = objectUrl;
            image.hidden = false;
            image.style.display = 'block';
            status.textContent = button.getAttribute('data-ready');
        }).catch(function (error) {
            if (requestRevision === revision) status.textContent = error.message || button.getAttribute('data-error');
        }).then(function () {
            button.disabled = false;
            spinner.classList.remove('is-active');
        });
    });
    window.addEventListener('pagehide',clearPreview);
});
