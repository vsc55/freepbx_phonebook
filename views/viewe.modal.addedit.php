<?php
	$name = isset($name) ? $name : '';
	$number = isset($number) ? $number : '';
	$speeddial = isset($speeddial) ? $speeddial : '';
?>

<!-- Add/Edit Modal -->
<div id="pbForm" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="pbFormLabel" aria-hidden="true" role="dialog">
	<div class="modal-dialog modal-dialog-centered modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h2 class="modal-title">
					<?php echo _("Add or Replace Entry")?>
				</h2>
			</div>
			<div class="modal-body">
				<form autocomplete="off" name="edit" id="edit" action="" method="post">
					<input type="hidden" name="action" id="formaction" value="add">
					<input type="hidden" name="editname" id="editname" value="">
					<input type="hidden" name="editnumber" id="editnumber" value="">
					<input type="hidden" name="editspeeddial" id="editspeeddial" value="">
					<!--Name-->
					<div class="element-container">
						<div class="row">
							<div class="col-md-12">
								<div class="row">
									<div class="form-group">
										<div class="col-md-3">
											<label class="control-label" for="name"><?php echo _("Name") ?></label>
											<i class="fa fa-question-circle fpbx-help-icon" data-for="name"></i>
										</div>
										<div class="col-md-9">
											<input type="text" class="form-control" id="name" name="name" value="<?php echo $name; ?>" required>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<span id="name-help" class="help-block fpbx-help-block"><?php echo _("Enter the name")?></span>
							</div>
						</div>
					</div>
					<!--END Name-->
					<!--Number-->
					<div class="element-container">
						<div class="row">
							<div class="col-md-12">
								<div class="row">
									<div class="form-group">
										<div class="col-md-3">
											<label class="control-label" for="number"><?php echo _("Number") ?></label>
											<i class="fa fa-question-circle fpbx-help-icon" data-for="number"></i>
										</div>
										<div class="col-md-9">
											<input type="tel" class="form-control" id="number" name="number" value="<?php echo $number; ?>">
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<span id="number-help" class="help-block fpbx-help-block"><?php echo _("Enter the number (For CallerID lookup to work it should match the CallerID received from network)")?></span>
							</div>
						</div>
					</div>
					<!--END Number-->
					<!--Speed Dial Code-->
					<div class="element-container">
						<div class="row">
							<div class="col-md-12">
								<div class="row">
									<div class="form-group">
										<div class="col-md-3">
											<label class="control-label" for="speeddial"><?php echo _("Speed Dial Code") ?></label>
											<i class="fa fa-question-circle fpbx-help-icon" data-for="speeddial"></i>
										</div>
										<div class="col-md-9">
											<input type="text" class="form-control" id="speeddial" name="speeddial" value="<?php echo $speeddial; ?>">
											<div class="alert alert-warning mt-3" role="alert">
												<i class="fa fa-exclamation-triangle mr-1"></i>
												<?php echo _("If you use an existing Speed Dial,then it will be removed from the used one."); ?>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<span id="speeddial-help" class="help-block fpbx-help-block"><?php echo _("Enter a speed dial code<br/>Speeddial module is required to use speeddial codes ")?></span>
							</div>
						</div>
					</div>
					<!--END Speed Dial Code-->
					<!--Set Speed Dial-->
					<div class="element-container">
						<div class="row">
							<div class="col-md-12">
								<div class="row">
									<div class="form-group">
										<div class="col-md-3">
											<label class="control-label" for="gensd"><?php echo _("Set Speed Dial") ?></label>
											<i class="fa fa-question-circle fpbx-help-icon" data-for="gensd"></i>
										</div>
										<div class="col-md-9 radioset">
											<input type="radio" name="gensd" id="gensdyes" value="yes" CHECKED >
											<label for="gensdyes"><?php echo _("Yes");?></label>
											<input type="radio" name="gensd" id="gensdno" value="no">
											<label for="gensdno"><?php echo _("No");?></label>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<span id="gensd-help" class="help-block fpbx-help-block"><?php echo _("Select Yes to have a speed dial created automatically for this number")?></span>
							</div>
						</div>
					</div>
					<!--END Set Speed Dial-->
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">
					<i class="fa fa-times"></i>
					<?php echo _("Cancel")?>
				</button>
				<button type="button" class="btn btn-success" id="editformsubmit">
					<i class="fa fa-check"></i>
					<?php echo _("Apply")?>
				</button>
			</div>
		</div>
	</div>
</div>
<!--END MODAL-->