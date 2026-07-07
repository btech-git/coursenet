<div class="form">

<?php echo CHtml::beginForm(); ?>
	<div class="container">
		<div class="span-12">
			<div class="row">
				<?php echo CHtml::label('Payment #', false); ?>
				<?php echo CHtml::encode($model->header->getCodeNumber(PaymentHeader::CN_CONSTANT)); ?>
			</div>

			<div class="row">
				<?php echo CHtml::label('Tanggal', false); ?>
				<?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
					'model'=>$model->header,
					'attribute'=>'date',
					// additional javascript options for the date picker plugin
					'options'=>array(
						'dateFormat'=>'yy-mm-dd',
					),
					'htmlOptions'=>array(
						'readonly'=>true,
					),
				)); ?>
				<?php echo CHtml::error($model->header, 'date'); ?>
			</div>
			
			<div class="row">
				<?php echo CHtml::label('Catatan', ''); ?>
				<?php echo CHtml::activeTextArea($model->header, 'note', array('rows'=>5, 'cols'=>30)); ?>
				<?php echo CHtml::error($model->header, 'note'); ?>
			</div>
		</div>

		<div class="span-12 last">
			
			<div class="row">
				<?php echo CHtml::label('Request #', ''); ?>
				<?php echo CHtml::activeTextField($model->header, 'allocation_request_detail_id', array(
						'readonly'=>true, 
						'onclick'=>'$("#allocation-request-dialog").dialog("open"); return false;', 
						'onkeypress'=>'if (event.keyCode == 13) { 
								$("#allocation-request-dialog").dialog("open"); return false; 
							}'
						)); ?>
				<?php echo CHtml::error($model->header,'allocation_request_detail_id'); ?>

				<?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
					'id'=>'allocation-request-dialog',
					// additional javascript options for the dialog plugin
					'options'=>array(
						'title'=>'Allocation Request Detail',
						'autoOpen'=>false,
						'width'=>'auto',
						'modal'=>true,
					),
				)); ?>
				<?php $this->widget('zii.widgets.grid.CGridView', array(
					'id'=>'allocation-request-grid',
					'dataProvider'=>$allocationRequestDetailDataProvider,
					'filter'=>$allocationRequestDetail,
					'selectionChanged'=>'js:function(id) {
						$("#'.CHtml::activeId($model->header, 'allocation_request_detail_id').'").val($.fn.yiiGridView.getSelection(id));
						$("#allocation-request-dialog").dialog("close");
						if ($.fn.yiiGridView.getSelection(id) == "")
						{
							$("#user_full_name").html("");
							$("#user_email").html("");
							$("#unit_price").html("");
							$("#allocation_request_material_name").html("");
							$("#allocation_request_shift_name").html("");
							$("#allocation_request_alternative_shift_name").html("");

						}
						else
						{
							$.ajax({
								type: "POST",
								dataType: "JSON",
								url: "'.CController::createUrl('ajaxJsonAllocationRequest', array('id'=>$model->header->id)).'",
								data: $("form").serialize(),
								success: function(data) {
									$("#user_full_name").html(data.userFullName);
									$("#user_email").html(data.userEmail);
									$("#unit_price").html(data.unitPrice);
									$("#allocation_request_material_name").html(data.allocationRequestMaterialName);
									$("#allocation_request_shift_name").html(data.allocationRequestShiftName);
									$("#allocation_request_shift_description").html(data.allocationRequestShiftDescription);
									$("#allocation_request_alternative_shift_name").html(data.allocationRequestAlternativeShiftName);
									$("#allocation_request_alternative_shift_description").html(data.allocationRequestAlternativeShiftDescription);
								},
							});
						}
					}',
					'columns' => array(
						array(
							'header' => 'Nama Murid',
							'value' => 'CHtml::value($data, "user.information.full_name")'
						),
						array(
							'header' => 'Email',
							'value' => 'CHtml::value($data, "user.email")'
						),
						'unit_price',
						'payment',	//custom attribute
						array(
							'header' => 'Material',
							'value' => 'CHtml::value($data, "allocationRequest.material.name")'
						),
						array(
							'header' => 'Shift Main',
							'value' => 'CHtml::value($data, "allocationRequest.shiftPackageIdMain.shift.description")'
						),
						array(
							'header' => 'Shift Alternative',
							'value' => 'CHtml::value($data, "allocationRequest.shiftPackageIdAlternative.shift.description")'
						),
					),
				));?>
				<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
			</div>

			<div class="row">
				<?php echo CHtml::label('Nama Murid', ''); ?>
				<?php echo CHtml::openTag('span', array('id' => 'user_full_name')); ?>
				<?php echo CHtml::encode(CHtml::value($model->header, 'user.information.full_name')); ?>
				<?php echo CHtml::closeTag('span'); ?>
			</div>

			<div class="row">
				<?php echo CHtml::label('Email', ''); ?>
				<?php echo CHtml::openTag('span', array('id' => 'user_email')); ?>
				<?php echo CHtml::encode(CHtml::value($model->header, 'user.email')); ?>
				<?php echo CHtml::closeTag('span'); ?>
			</div>

			<div class="row">
				<?php echo CHtml::label('Material', ''); ?>
				<?php echo CHtml::openTag('span', array('id' => 'allocation_request_material_name')); ?>
				<?php echo CHtml::encode(CHtml::value($model->header, 'allocationRequest.material.name')); ?>
				<?php echo CHtml::closeTag('span'); ?>
			</div>

			<div class="row">
				<?php echo CHtml::label('Harga', ''); ?>
				<?php echo CHtml::openTag('span', array('id' => 'unit_price')); ?>
				<?php echo CHtml::encode(CHtml::value($model->header, 'unit_price')); ?>
				<?php echo CHtml::closeTag('span'); ?>
			</div>

			<div class="row">
				<?php echo CHtml::label('Shift Package Main', ''); ?>
				<?php echo CHtml::openTag('span', array('id' => 'allocation_request_shift_name')); ?>
				<?php echo CHtml::encode(CHtml::value($model->header, 'allocationRequest.shiftPackageIdMain.shift.name')); ?>
				<?php echo CHtml::closeTag('span'); ?>
				<span id="allocation_request_shift_description">
					<?php echo CHtml::encode(CHtml::value($model->header, 'allocationRequest.shiftPackageIdMain.shiftdescription')); ?>
				</span>
			</div>

			<div class="row">
				<?php echo CHtml::label('Shift Package Alternative', ''); ?>
				<?php echo CHtml::openTag('span', array('id' => 'allocation_request_alternative_shift_name')); ?>
				<?php echo CHtml::encode(CHtml::value($model->header, 'allocationRequest.shiftPackageIdAlternative.sfhit.name')); ?>
				<?php echo CHtml::closeTag('span'); ?>
				<span id="allocation_request_alternative_shift_description">
					<?php echo CHtml::encode(CHtml::value($model->header, 'allocationRequest.shiftPackageIdAlternative.shfit.description')); ?>
				</span>
			</div>
		</div>
	</div>

	<hr />

	<div class="row">
		<?php echo CHtml::button('Add Payment', array(
			'name'=>'Search',
			'onclick' => '$.ajax({
				type: "POST",
				url: "'. CController::createUrl('ajaxHtmlAddDetail', array('id' => $model->header->id)). '",
				data: $(form).serialize(),
				success: function(html){
					$("#detail_div").html(html);
				}
			})'
		)); ?>
	</div>

	<div class="row">
		<?php echo CHtml::error($model->header, 'error'); ?>
	</div>
	
	<div id="detail_div">
		<?php $this->renderPartial('_detail', array('model'=>$model)); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton('Submit', array('name'=>'Submit', 'confirm'=>'Are you sure you want to save?')); ?>
	</div>

<?php echo CHtml::endForm(); ?>

</div><!-- form -->
