function pbGetTable() { return $('#pbgrid'); }
function pbGetForm()  { return $('#pbForm'); }
function pbGetImportForm()  { return $('#importForm'); }


function linkFormatter(value, row, index)
{
	let html = '';
	html += '<a href="#" class="editCmd" data-action="edit" data-number="'+row.number+'" data-name="'+row.name+'" data-dial="'+row.dial+'">';
	html += '	<i class="fa fa-pencil"></i>';
	html += '</a>';
	html += '&nbsp;';
	html += '<a href="#" class="delCmd" data-action="delete" data-number="' + row.number + '" data-speeddial="' + row.dial + '">';
	html += '	<i class="fa fa-trash"></i>';
	html += '</a>';
	return html;
}

function pbNumberExists(num, excludeNum = null)
{
	const norm = v => String(v).trim();
	const data = pbGetTable().bootstrapTable('getData', { useCurrentPage: false });
	return data.some(row => {
		if (excludeNum !== null && norm(row.number) === norm(excludeNum)) {
			return false;
		}
		return norm(row.number) === norm(num);
	});
}



/** Auto-refresh functionality **/
let refreshTimer = null;
function pbSetGridAutoRefresh(seconds, silent = false)
{
	if (refreshTimer)
	{
		clearInterval(refreshTimer);
		refreshTimer = null;
	}
	if (seconds > 0)
	{
		refreshTimer = setInterval(() => {
			pbGetTable().bootstrapTable('refresh', { silent: true });
		}, seconds * 1000);
		if (!silent)
		{
			fpbxToast(sprintf(_("Auto-refresh interval set to %s seconds"), seconds), '', 'info');
		}
	}
	else
	{
		if (!silent)
		{
			fpbxToast(_("Auto-refresh disabled"), '', 'info');
		}
	}
}

function loadRefreshSetting(silent = false)
{
	const saved = localStorage.getItem('pbgrid.refreshInterval') || '10';
	$('#refreshInterval').val(saved);
  	pbSetGridAutoRefresh(parseInt(saved, 10), silent);
}
/** Auto-refresh functionality **/


$(document).ready(function()
{
	loadRefreshSetting(true);
	$('#refreshInterval').on('change', function ()
	{
		const val = this.value;
		localStorage.setItem('pbgrid.refreshInterval', val);
		pbSetGridAutoRefresh(parseInt(val, 10), false);
	});

	// Clear form on close, set default action to 'add'
	pbGetForm().on('hidden.bs.modal', function ()
	{
		// Reset form fields
		const f = this.querySelector('form');
		if (f) f.reset();
		
		// Clear any previous validation states
		$(this).find('.element-container').removeClass('has-error has-warning has-success');
		$(this).find('.element-container .input-warn').remove();

		// If you have active tooltips, avoid "ghosts"
		$(this).find('[data-toggle="tooltip"]').tooltip('dispose');
	});

	pbGetForm().on('show.bs.modal', function ()
	{
		const action = $(this).find('[name="action"]').val();
		const title = (action === 'add') ? _("Add Phonebook Entry") : _("Edit Phonebook Entry");
		$(this).find('.modal-title').text(title);
	});

	pbGetForm().on('shown.bs.modal', function ()
	{
		$('#name').focus();
	});

	$(document).on('click', 'a.editCmd', function (e)
	{
		e.preventDefault();
		const number = $(this).data('number');
		const name = $(this).data('name');
		const dial = $(this).data('dial');
		$("#formaction").val("edit");
		$("#editname").val(name);
		$("#editnumber").val(number);
		$("#editspeeddial").val(dial);
		$("#name").val(name);
		$("#number").val(number);
		$("#speeddial").val(dial);
		
		pbGetForm().modal('show');
	});

	$('#editformsubmit').on('click', function (e)
	{
		e.preventDefault();

		const $form  = pbGetForm();
		const $table = pbGetTable();

		const $name 	 = $form.find('#name');
		const $number 	 = $form.find('#number');
		const $speeddial = $form.find('#speeddial');

		const name 		= $name.val().trim();
		const number 	= $number.val().trim();
		const speeddial = $speeddial.val().trim();

		const editname 		= $form.find('#editname').val();
		const editnumber 	= $form.find('#editnumber').val();
		const editspeeddial = $form.find('#editspeeddial').val();

		const gensd 	 = $form.find('input[name="gensd"]:checked').val();
		const formaction = $form.find('#formaction').val();
		const exclude 	 = (formaction === 'edit') ? editnumber : null;

		// **** Validation for form fields ****
		if (!name)								{ return warnInvalid($name, _("Please enter a valid Name")); }
		if (!number || !isDialpattern(number)) 	{ return warnInvalid($number, _("Please enter a valid Number")); }

		if (gensd === "on")
		{
			if (!speeddial || !isDialpattern(speeddial))
			{
				return warnInvalid($speeddial, _("Please enter a valid Speeddial code or leave it empty when Set Speed Dial=No "));
			}
		}
		
		if (pbNumberExists(number, exclude))
		{
			return warnInvalid($number, _("Duplicate phonebook number"));
		}

		if (name === editname && number === editnumber && speeddial === editspeeddial)
		{
			fpbxToast(_("No changes detected."), '', 'info');
			$form.modal('hide');
			return;
		}
		// **** End of Validation ****

		const post_data = {
			module: 'phonebook',
			command: formaction,
			name,
			number,
			speeddial,
			gensd,
			editname,
			editnumber,
			editspeeddial,
		}
  		
		$.post(window.FreePBX.ajaxurl, post_data, function(){})
		.done(function (data)
		{
			fpbxToast(data.message, '', (data.status ? 'success' : 'error') );
			if (data.status)
			{
				$form.modal('hide');
				$table.bootstrapTable('refresh');
			}
		})
		.fail(function ()
		{
			fpbxToast(_("AJAX error"), '', 'error');
		});
	});

	$(document).on('click', 'a.delCmd', function (e)
	{
		e.preventDefault();
		const number = $(this).data('number');
		const speeddial = $(this).data('speeddial');
		fpbxConfirm(
			sprintf(_("Are you sure you want to delete %s (speed dial %s)?"), number, speeddial),
			_("YES"),
			_("NO"),
			function()
			{
				const post_data = {
					module: 'phonebook',
					command: 'delete',
					number,
					speeddial
				};
				$.post(window.FreePBX.ajaxurl, post_data)
				.done(function(data)
				{
					fpbxToast(data.message, '', (data.status ? 'success' : 'error') );
					pbGetTable().bootstrapTable('refresh');
				})
				.fail(function() {
					fpbxToast(_("AJAX error"), '', 'error');
				});
			}
		);
	});

	$(".emptyCmd").click(function (e) {
		e.preventDefault();
		fpbxConfirm(
			_("Are you sure you want to delete all existing phonebook entries?"),
			_("YES"),
			_("NO"),
			function()
			{
				const post_data = {
					module: 'phonebook',
					command: 'empty',
				};
				$.post(window.FreePBX.ajaxurl, post_data)
				.done(function(data)
				{
					fpbxToast(data.message, '', (data.status ? 'success' : 'error') );
					pbGetTable().bootstrapTable('refresh');
				})
				.fail(function() {
					fpbxToast(_("AJAX error"), '', 'error');
				});
			}
		);
	});

	$(document).on('click', '.exportCmd', function (e)
	{
 		e.preventDefault();
		if (!pbGetTable().bootstrapTable('getData', { useCurrentPage: false }).length)
		{
			fpbxToast(_("No phonebook record to export.."), '', 'warning');
			return false;
		}

		const format = $(this).data('format') || 'csv';
		const get_data = {
			module: 'phonebook',
			command: 'export',
			format_export: format
		};
		const query = $.param(get_data);
		const url = window.FreePBX.ajaxurl + "?" + query;
		window.location = url;
	});


	pbGetImportForm().on('hidden.bs.modal', function ()
	{
		const $m = $(this);

		// Reset form fields
		const f = this.querySelector('form');
		if (f) f.reset();

		// Clear file input manually
		$m.find('input[type="file"][name="import_file"]').val('');
		
		// Clear filename display
		$m.find('span.filename').text('');
		

		// Clear any previous validation states
		$(this).find('.element-container').removeClass('has-error has-warning has-success');
		$(this).find('.element-container .input-warn').remove();

		// If you have active tooltips, avoid "ghosts"
		$(this).find('[data-toggle="tooltip"]').tooltip('dispose');
	});

	$(".importSubmitCmd").click(function (e)
	{
		e.preventDefault();
		const acction = $(this).data('action') || null;
		const $table  = pbGetTable();
		const $modal  = pbGetImportForm();
		const $form	  = $modal.find('form');
		const $format = $form.find('select[name="import_format"]');
		const $file   = $form.find('input[name="import_file"]');
		const $text   = $form.find('textarea[name="import_text"]');

		const format	= $format.val() || 'csv';
		const file		= $file.val().trim();
		const fileInput	= $file[0].files[0] || null;
		const text		= $text.val().trim();
		
		const formData = new FormData();
		formData.append('module', 'phonebook');
		formData.append('command', 'import');
		formData.append('action', acction);
		formData.append('format', format);

		switch (acction)
		{
			case 'importfile':
				if (file === "" || !fileInput)
				{
					return warnInvalid($file, _("No file selected.. Please select proper file to proceed further"));
				}
				formData.append('newdata', fileInput);
				break;

			case 'importtext':
				
				if (text === "")
				{
					return warnInvalid($text, _("No data found.. Please enter proper data to proceed further"));
				}
				formData.append('newdata', text);
				break;

			default:
				fpbxToast(_("Invalid action"), '', 'error');
				return false;
		}

		$.ajax({
			url: window.FreePBX.ajaxurl,
			type: 'POST',
			data: formData,
			processData: false,
			contentType: false
		})
		.done(function (data) {
			fpbxToast(data.message, '', (data.status ? 'success' : 'error'));
			if (data.status) {
				$modal.modal('hide');
				$table.bootstrapTable('refresh');
			}
		})
		.fail(function () {
			fpbxToast(_("AJAX error"), '', 'error');
		});

	});

});