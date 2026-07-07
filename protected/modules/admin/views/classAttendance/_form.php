<div class="form">

<?php echo CHtml::beginForm(); ?>
	<div class="container">
		<div class="span-12">
			<div class="row">
				<?php echo CHtml::label('Class Attendance #', false); ?>
				<?php echo CHtml::encode($model->header->getCodeNumber(ClassAttendanceHeader::CN_CONSTANT)); ?>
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
				<?php echo CHtml::label('Class Detail', ''); ?>
				<?php echo CHtml::activeTextField($model->header, 'allocation_class_date_id', array(
						'readonly'=>true, 
						'onclick'=>'$("#allocation-class-dialog").dialog("open"); return false;', 
						'onkeypress'=>'if (event.keyCode == 13) { 
							$("#allocation-class-dialog").dialog("open"); return false; 
						}'
						)); ?>
				<?php echo CHtml::error($model->header,'allocation_class_date_id'); ?>

				<?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
					'id'=>'allocation-class-dialog',
					// additional javascript options for the dialog plugin
					'options'=>array(
						'title'=>'Allocation Class',
						'autoOpen'=>false,
						'width'=>'auto',
						'modal'=>true,
					),
				)); ?>
				<?php $this->widget('zii.widgets.grid.CGridView', array(
					'id'=>'allocation-class-grid',
					'dataProvider'=>$allocationClassDataProvider,
					'filter'=>$allocationClass,
					'selectionChanged'=>'js:function(id) {
						$("#'.CHtml::activeId($model->header, 'allocation_class_date_id').'").val($.fn.yiiGridView.getSelection(id));
						$("#allocation-class-dialog").dialog("close");
						if ($.fn.yiiGridView.getSelection(id) == "")
						{
							$("#allocation_class_material_name").html("");
							$("#allocation_class_shift_name").html("");
							$("#allocation_class_alternative_shift_name").html("");

						}
						else
						{
							$.ajax({
								type: "POST",
								dataType: "JSON",
								url: "'.CController::createUrl('ajaxJsonAllocationClass', array('id'=>$model->header->id)).'",
								data: $("form").serialize(),
								success: function(data) {
									$("#allocation_class_material_name").html(data.allocationClassMaterialName);
									$("#allocation_class_shift_name").html(data.allocationClassShiftName);
									$("#allocation_class_shift_description").html(data.allocationClassShiftDescription);
									$("#allocation_class_alternative_shift_name").html(data.allocationClassAlternativeShiftName);
									$("#allocation_class_alternative_shift_description").html(data.allocationClassAlternativeShiftDescription);
								},
							});
						}
					}',
					'columns' => array(
						array(
							'header' => 'Material',
							'value' => 'CHtml::value($data, "material.name")'
						),
						array(
							'header' => 'Room',
							'value' => 'CHtml::value($data, "room.name")'
						),
						array(
							'header' => 'Instructor',
							'value' => 'CHtml::value($data, "userIdInstructor.information.full_name")'
						),
					),
				));?>
				<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
			</div>

			<div class="row">
				<?php echo CHtml::label('Material', ''); ?>
				<?php echo CHtml::openTag('span', array('id' => 'allocation_class_material_name')); ?>
				<?php echo CHtml::encode(CHtml::value($model->header, 'allocationClassDate.allocationClass.schedulePackageShift.schedulePackage.material.name')); ?>
				<?php echo CHtml::closeTag('span'); ?>
			</div>

			<div class="row">
				<?php echo CHtml::label('Shift Package', ''); ?>
				<?php echo CHtml::openTag('span', array('id' => 'allocation_class_shift_name')); ?>
				<?php echo CHtml::encode(CHtml::value($model->header, 'allocationClassDate.allocationClass.schedulePackageShift.schedulePackageShiftDetail')); ?>
				<?php echo CHtml::closeTag('span'); ?>
				<span id="allocation_class_shift_description">
					<?php echo CHtml::encode(CHtml::value($model->header, 'allocationClassDate.allocationClass.schedulePackageShift.shiftPackageShiftDetail')); ?>
				</span>
			</div>

		</div>

		<div class="span-12 last">
			<div class="row">
				<?php echo CHtml::label('Room', ''); ?>
				<?php echo CHtml::activeDropDownList($model->header, 'room_id',
					CHtml::listData(Room::model()->findAll(), 'id', 'name'),
					array(
						'empty' => '-Select Room-',
					)); ?>
				<?php echo CHtml::error($model->header, 'room_id'); ?>
			</div>
			
			<div class="row">
				<?php echo CHtml::label('Instructor', ''); ?>
				<?php echo CHtml::activeDropDownList($model->header, 'user_id_instructor',
					CHtml::listData(User::model()->findAll('user_category_id = 2'), 'id', 'information.full_name'),
					array(
						'empty' => '-Select Instructor-',
					)); ?>
				<?php echo CHtml::error($model->header, 'user_id_instructor'); ?>
			</div>
			
			<div class="row">
				<?php echo CHtml::label('Catatan', ''); ?>
				<?php echo CHtml::activeTextArea($model->header, 'note', array('rows'=>5, 'cols'=>30)); ?>
				<?php echo CHtml::error($model->header, 'note'); ?>
			</div>
		</div>
	</div>

	<hr />

	<div class="row">
		<?php echo CHtml::hiddenField('AllocationClassRequestId'); ?>
		<?php echo CHtml::button('Add Schedule', array(
			'onclick'=>'$("#allocation-schedule-dialog").dialog("open"); return false;', 
			'onkeypress'=>'if (event.keyCode == 13) { 
				$("#allocation-schedule-dialog").dialog("open"); return false; 
			}'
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

<?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
	'id'=>'allocation-schedule-dialog',
	// additional javascript options for the dialog plugin
	'options'=>array(
		'title'=>'Allocation Class Request',
		'autoOpen'=>false,
		'width'=>'auto',
		'modal'=>true,
	),
)); ?>
	<?php $this->widget('zii.widgets.grid.CGridView', array(
		'id'=>'allocation-schedule-grid',
		'dataProvider'=>$allocationClassRequestDataProvider,
		'filter'=>$allocationClassRequest,
		'selectionChanged'=>'js:function(id) {
			$("#AllocationClassRequestId").val($.fn.yiiGridView.getSelection(id));
			$("#allocation-schedule-dialog").dialog("close");
			
				$.ajax({
					type: "POST",
					url: "'.CController::createUrl('ajaxHtmlAddDetail', array('id'=>$model->header->id)).'",
					data: $("form").serialize(),
					success: function(html) {
						$("#detail_div").html(html)
					},
				});
		}',
		'columns' => array(
			array(
				'header' => 'Name',
				'value' => 'CHtml::value($data, "allocationRequestDetail.user.information.full_name")'
			),
			array(
				'header' => 'Material',
				'value' => 'CHtml::value($data, "allocationClass.material.name")'
			),
			array(
				'header' => 'Room',
				'value' => 'CHtml::value($data, "allocationClass.room.name")'
			),
		),
	));?>
<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>