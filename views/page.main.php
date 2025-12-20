<?php
if (!defined('FREEPBX_IS_AUTH'))
{
	die('No direct script access allowed');
}
?>
<div class="container-fluid">
	<h1><?php echo _('Phonebook')?></h1>
	<div class="alert alert-info">
		<?php echo _('Use this module to create system wide speed dial numbers that can be dialed from any phone.')?>
	</div>
	<div class = "">
		<div class="row">
			<div class="col-sm-12">
				<div class="fpbx-container">
					<div class="display no-border">
						<div id="toolbar-all">
							<button type="button" class="btn btn-default addCmd" data-action="add" data-toggle="modal" data-target="#pbForm">
								<i class="fa fa-plus"></i> <?php echo _("Add Entry")?>
							</button>
							<button type="button" class="btn btn-default emptyCmd" data-action="empty">
								<i class="fa fa-exclamation-triangle"></i> <?php echo _("Empty")?>
							</button>
							<div class="btn-group">
								<button type="button" class="btn btn-default exportCmd" data-action="export" data-format="csv">
									<i class="fa fa-upload"></i> <?php echo _("Export")?>
								</button>
								<button type="button"
									class="btn btn-default dropdown-toggle dropdown-toggle-split" 
									data-toggle="dropdown"
									aria-haspopup="true"
									aria-expanded="false">
									<i class="fa fa-caret-down"></i>
									<span class="sr-only"><?php echo _("Toggle Dropdown")?></span>
								</button>
								<div class="dropdown-menu">
									<a class="dropdown-item exportCmd" href="#" data-action="export" data-format="csv"><b>CSV</b></a>
									<a class="dropdown-item exportCmd" href="#" data-action="export" data-format="json">JSON</a>
									<a class="dropdown-item exportCmd" href="#" data-action="export" data-format="xml">XML</a>
								</div>
							</div>
							<button type="button" class="btn btn-default importCmd" data-action="import" data-toggle="modal" data-target="#importForm">
								<i class="fa fa-download"></i> <?php echo _("Import")?>
							</button>
							
							<div class="input-group input-group mr-2 d-inline-flex flex-nowrap" style="width:auto; vertical-align:middle;">
								<div class="input-group-prepend">
									<span class="input-group-text">
										<i class="fa fa-refresh mr-1"></i> Auto
									</span>
								</div>
								<select id="refreshInterval" class="custom-select">
									<option value="0"><?php echo _("Disable") ?></option>
									<option value="5">5s</option>
									<option value="10">10s</option>
									<option value="30">30s</option>
									<option value="60">60s</option>
								</select>
							</div>
						</div>
						<table
							id="pbgrid"
							data-url="<?php echo $dataurl?>"
							data-cache="false"
							data-toolbar="#toolbar-all"
							data-maintain-selected="true"
							data-show-columns="true"
							data-show-toggle="true"
							data-show-refresh="true"
							data-toggle="table"
							data-pagination="true"
							data-search="true"
							class="table table-striped">
						    <thead>
						            <tr>
						            <th data-field="number" data-sortable="true"><?php echo _("Number")?></th>
						            <th data-field="name" data-sortable="true"><?php echo _("Name")?></th>
						            <th data-field="dial" data-sortable="true"><?php echo _("Speeddial")?></th>
						            <th data-field="number" data-formatter="linkFormatter" class="fit"><?php echo _("Actions")?></th>
						        </tr>
						    </thead>
						</table>
						<?php echo $pb->showPage("modal_addedit"); ?>
						<?php echo $pb->showPage("modal_import"); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>