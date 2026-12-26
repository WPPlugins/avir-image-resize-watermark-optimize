function switchTab(tabIds) {
	var tabs = document.querySelectorAll(".avir-ui-tabs li a");
	var tabContent = document.querySelectorAll(".avir-tab-content");
	var selectedTabInput = document.getElementById("tab_selected_id");
	var selectedTabs = [];
	
	if (tabIds === "show_all_tabs") {
		showAllTabs();
		return false;
	}
	for (var i = 0; i < tabContent.length; i++) {
		tabContent[i].style.display = "none";
	}
	for (var i = 0; i < tabs.length; i++) {
		tabs[i].classList.remove("active");
		tabs[i].classList.remove("selected-tab");
	}
	selectedTabs = tabIds.split(",").filter(Boolean); // Remove empty values
	selectedTabs.forEach(function (tabId) {
	var tab = document.getElementById(tabId);
	if (tab) {
		tab.style.display = "block";
		var link = document.querySelector('a[href="#' + tabId + '"]');
        if (link) link.classList.add('active');
	}
	});
	selectedTabInput.value = selectedTabs.join(",");  
	for (var i = 0; i < tabs.length; i++) {
		var tabId = tabs[i].getAttribute("href").substring(1);
		tabs[i].classList.toggle("selected-tab", selectedTabs.includes(tabId));
	}
}
function showAllTabs() {
	var tabs = document.querySelectorAll(".avir-ui-tabs li a");
	var tabContent = document.querySelectorAll(".avir-tab-content");
	var selectedTabInput = document.getElementById("tab_selected_id");
	for (var i = 0; i < tabContent.length; i++) {
		tabContent[i].style.display = "block";
	}
	for (var i = 0; i < tabs.length; i++) {
		tabs[i].classList.add("active");
	}
	selectedTabInput.value = "show_all_tabs";
	for (var i = 0; i < tabs.length; i++) {
		tabs[i].classList.remove("selected-tab");
	}}
	document.addEventListener("DOMContentLoaded", function() {
	var tabs = document.querySelectorAll(".avir-ui-tabs li a");
	for (var i = 0; i < tabs.length; i++) {
		tabs[i].addEventListener("click", function(event) {
			event.preventDefault();
			var tabId = this.getAttribute("href").substring(1);
			switchTab(tabId);
		});
	}
	var showAllButton = document.getElementById("show_all_tabs");
	if (showAllButton) showAllButton.addEventListener("click", function(event) {
		event.preventDefault();
		showAllTabs();
	});
});
function avir_exp_tt_showhide(targetId) {
	var icon=document.getElementById('icon');
	var target=document.getElementById(targetId);
    if (!target) return;
	var computedStyle=window.getComputedStyle(target);
	var isHidden=computedStyle.display === 'none';
	if (isHidden) {
		target.style.display='block';
		var height=target.scrollHeight;
		target.style.height=height + 'px';
	} else {
		target.style.display='none';
		target.style.height='0';
	}
}
function avir_show_modal(content) {
	var modal=document.createElement('div');
	modal.className='avir-modal-pu';
	var modalContent=document.createElement('div');
	modalContent.className='avir-modal-pu-content';
	var modalText=document.createElement('p');
	modalText.className='avir-modal-pu-text';
	modalText.textContent=content;
	var spinner=document.createElement('span');
    spinner.className='avir-rnw-spinner'; spinner.setAttribute('aria-hidden','true');
    modalContent.setAttribute('role','status'); modalContent.setAttribute('aria-live','polite');
    modalContent.appendChild(spinner); modalContent.appendChild(modalText);
	modal.appendChild(modalContent);
	document.body.appendChild(modal);
	modal.style.display='block';
}
function avir_form_checkbox_click(checkbox,table,alwaysOn) {
	if (checkbox && table) {
		var opacity=null;
		if ((checkbox && checkbox.checked) || alwaysOn==1) {
			var opacity=1;
			var trOClassName='avir_opt_row_tr leftborder';
			var trSClassName='avir_sel_row_trE avir_row_padleft';
			var trAClassName='avir_opt_row_tr_alert avir_row_padleft';
			var trBClassName='avir_opt_row_tr_alert avir_row_padleft en_input_dummy';
		} else if (checkbox) {
			var opacity=0.3;
			var trOClassName='avir_opt_row_tr';
			var trSClassName='avir_sel_row_trD avir_row_padleft';
			var trAClassName='avir_sel_row_trD avir_row_padleft';
			var trBClassName='avir_sel_row_trD avir_row_padleft';
		}
		if (opacity) {
			var rows=table.getElementsByTagName('tr');
			for (var i=0;i<rows.length; i++) {
				var rowId=rows[i].id;
                if (rows[i].querySelector('#features_show_media_ids, #rnw_editor_tools, #tweaks_content_clearance')) { rows[i].className=trSClassName; continue; }
				if (rowId.includes("enabler_")) {
					rows[i].className=trOClassName;
				} else if (rowId.includes("_attention_alrt")) {
					rows[i].className=trBClassName;
				} else {
					rows[i].className=trSClassName;
				}
				var inputs=rows[i].querySelectorAll('input');
				inputs.forEach(function(input) {
					if (rows[i].className === trAClassName) {
						input.parentNode.style.pointerEvents='none';
					} else {
						input.parentNode.style.pointerEvents='auto';
					}
				});
				var selects=rows[i].querySelectorAll('select');
				selects.forEach(function(select) {
					if (rows[i].className === trAClassName) {
						select.parentNode.style.pointerEvents='none';
					} else {
						select.parentNode.style.pointerEvents='auto';
					}
				});		
				var labels=rows[i].querySelectorAll('.avir_frm_labels_div label');
				labels.forEach(function(label) {
					if (rows[i].className === trAClassName) {
						label.style.pointerEvents='none';
					} else {
						label.style.pointerEvents='auto';
					}
				});				
			}	
		}
	}
}
function check_tr_exists_in_table(targetId,table){
	if (targetId && table) {
		var table=document.getElementById(table);
		var rows=table.getElementsByTagName('tr');
		var isIdExists=false;
		for (var i=0; i < rows.length; i++) {
			var row=rows[i];
			var rowId=row.id;
			if (rowId === targetId) {
				isIdExists=true;
				break;
			}
		}
	}
	if (isIdExists) return true;
	else 			return false;
}
jQuery(document).ready(function ($) {
    $('.delete').on('click', function (e) {
        e.preventDefault();
        $('.avir-wtm-image').hide();
        $('input[name="wm_img"]').val("");
        $('#delete-wtm').val("delete");
    });
    $("#add-img").on("change",function (e) {
        if (!e.target.files || !e.target.files.length) return;
        var image_type=e.target.files[0].type;
        var allowedType=['image/jpeg','image/png'];
        if (image_type && !($.inArray(image_type, allowedType)>-1)) {
            $('input[type="file"]').addClass('avir-attention');
            // Let the server report an invalid selected file; never silently keep the old one.
            $('#delete-wtm').val("update");
        } else {
            $('input[type="file"]').removeClass('avir-attention');
            $('#delete-wtm').val("update");
            $('#wtm-preview').remove();
            $("#avir-wtm-image").remove();
            $('.avir-wtm-image').show();
            $('.avir-wtm-image').prepend('<img id="wtm-preview" class="avir-wtm-image"/>');
            $('#wtm-preview').attr('src',URL.createObjectURL(e.target.files[0]));
        }
    });
	/*Alerts*/
	var close=document.getElementsByClassName("avir-closebtn");
	var i;
	for (i=0; i < close.length; i++) {
		close[i].onclick=function(){
			var div=this.parentElement;
			div.style.opacity="0";
			setTimeout(function(){ div.style.display="none"; }, 600);
		}
	}
	/*Settings page sections*/
	var tables=document.getElementsByTagName('table');
	var s=0;
	for (var i=0; i < tables.length; i++) {
		var table=tables[i];
		var tableId=table.id;
		if (tableId.indexOf('tbl_avir_form_')>=0) {
			var str='enabler_resize_enable|resize_enable,enabler_tweaks_enable|tweaks_enable,enabler_features_enable|features_enable';
			var numbers=str.split(',');
			var sum=0;
			for (var b=0; b<numbers.length; b++) {
				var stArr=numbers[b].split('|');
				var enabler_exists=check_tr_exists_in_table(stArr[0],tableId);
					let tableV=document.getElementById(tableId);
					let checkboxV=document.getElementById(stArr[1]);
				if (enabler_exists===true && checkboxV) {
					avir_form_checkbox_click(checkboxV,tableV,0);
					checkboxV.addEventListener("click", function(){ avir_form_checkbox_click(checkboxV,tableV,0) });
					break;
				} else {
					avir_form_checkbox_click(checkboxV,tableV,1);
				}
			}
		}
	}
});
// Use the actual submit event, including keyboard submission and native validation.
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('avir_r_settings');
    if (!form) return;
    var submitting = false;
    form.addEventListener('submit', function (event) {
        if (submitting) { event.preventDefault(); return; }
        submitting = true;
        var reset = document.getElementById('reset_to_defaults');
        var batch = document.getElementById('proc_batch_img_numbers');
        var message = reset && reset.checked ? form.dataset.resetMessage : batch && batch.value.trim() ? form.dataset.batchMessage : form.dataset.saveMessage;
        avir_show_modal(message);
    });
    window.addEventListener('pageshow', function (event) {
        if (!event.persisted) return;
        submitting = false;
        var modal = document.querySelector('.avir-modal-pu'); if (modal) modal.remove();
    });
    document.querySelectorAll('.avir-rnw-tab-link').forEach(function (link) {
        link.addEventListener('click', function (event) { event.preventDefault(); switchTab(link.hash.slice(1)); });
    });
});

// The server provides the validated tab in a hidden field, not executable HTML.
document.addEventListener('DOMContentLoaded',function(){
    var initial=document.getElementById('avir-rnw-initial-tab');
    if(initial) setTimeout(function(){ switchTab(initial.value); },50);
    document.querySelectorAll('[data-avir-tooltip]').forEach(function(control){
        control.addEventListener('click',function(){avir_exp_tt_showhide(control.getAttribute('data-avir-tooltip'));});
    });
});
