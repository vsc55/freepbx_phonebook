<!--import MODAL-->
<div id="importForm" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="pbFormLabel" aria-hidden="true" role="dialog">
	<div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
		<div class="modal-content">
			<div class="modal-header">
				<h2 class="modal-title">
					<?php echo _("Import Phonebook")?>
				</h2>
			</div>
			<div class="modal-body">
				<form autocomplete="off" enctype="multipart/form-data" name="import" action="" method="post">
					<!-- Allow up to 1mb of phonebooks -->
					<input type="hidden" name="MAX_FILE_SIZE" value="1048576">
					<input type="hidden" name="action" value="import">
					<!--Format-->
					<div class="element-container">
						<div class="row">
							<div class="col-md-12">
								<div class="row">
									<div class="form-group">
										<div class="col-md-3">
											<label class="control-label" for="import_format"><?php echo _("Format Import") ?></label>
											<i class="fa fa-question-circle fpbx-help-icon" data-for="import_format"></i>
										</div>
										<div class="col-md-9">
											<select class="form-control" id="import_format" name="import_format" required>
												<option value="csv" selected>CSV</option>
												<option value="json">JSON</option>
												<option value="xml">XML</option>
											</select>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<span id="import_format-help" class="help-block fpbx-help-block">
									<?php echo _("Select the format of the data you want to import (CSV, JSON, XML).")?>
									<br/><br/>
									<strong>CSV</strong><br/>
									Name;Number;Speeddial<br/>
									Example: John Doe;12345678;123<br/><br/>

									<strong>JSON</strong><br/>
									[{ "name": "John Doe", "number": "12345678", "speeddial": "123" }]<br/><br/>

									<strong>XML</strong><br/>
									&lt;entry&gt;...&lt;/entry&gt;
								</span>
							</div>
						</div>
					</div>
					<!--END Format-->
					<!--File-->
					<div class="element-container">
						<div class="row">
							<div class="col-md-12">
								<div class="row">
									<div class="form-group">
										<div class="col-md-3">
											<label class="control-label" for="import_file"><?php echo _("Import from File") ?></label>
											<i class="fa fa-question-circle fpbx-help-icon" data-for="import_file"></i>
										</div>
										<div class="col-md-9">
											<span class="btn btn-default btn-file">
												<i class="fa fa-folder-open"></i>
												<?php echo _("Browse")?> <input type="file" class="form-control" name="import_file" id="import_file">
											</span>
											<span class="filename"></span>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<span id="import_file-help" class="help-block fpbx-help-block"><?php echo _("Upload a file containing phonebook entries in the selected format.")?></span>
							</div>
						</div>
					</div>
					<!--END File-->
					<!--TextArea-->
					<div class="element-container">
						<div class="row">
							<div class="col-md-12">
								<div class="row">
									<div class="form-group">
										<div class="col-md-3">
											<label class="control-label" for="import_text"><?php echo _("Import from Text") ?></label>
											<i class="fa fa-question-circle fpbx-help-icon" data-for="import_text"></i>
										</div>
										<div class="col-md-9">
											<textarea  class="form-control" id="import_text" name="import_text" rows="5" placeholder="<?php echo _("Paste CSV, JSON or XML phonebook data here") ?>" disabled></textarea>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<span id="import_text-help" class="help-block fpbx-help-block"><?php echo _("Paste the phonebook data directly here using the selected format. Useful for quick imports without uploading a file.")?></span>
							</div>
						</div>
					</div>
					<!--END TextArea-->
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">
					<i class="fa fa-times"></i>
					<?php echo _("Cancel")?>
				</button>
				<div class="btn-group" role="group" aria-label="Import Actions">
					<button type="button" class="btn btn-success importSubmitCmd" data-action="importfile">
						<i class="fa fa-upload"></i>
						<?php echo _("Import File")?>
					</button>
					<button type="button" class="btn btn-success importSubmitCmd" data-action="importtext" disabled>
						<i class="fa fa-upload "></i>
						<?php echo _("Import Text")?>
					</button>
				</div>
			</div>
		</div>
	</div>
</div>
<!--END MODAL-->