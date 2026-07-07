<?php Yii::app()->clientScript->registerScript('request', ''); ?>

<?php echo CHtml::beginForm(); ?>

<div>

	<?php echo CHtml::dropDownList('MaterialId', false, CHtml::listData(Material::model()->findAll('id NOT IN (SELECT material_id FROM tblcn_material WHERE material_id IS NOT NULL)'), 'id', 'name'), array(
		'empty' => '-- Pilih Materi --',
		'onchange' => '
			 $.ajax({
				type: "POST",
				dataType: "JSON",
				url: "' . CController::createUrl('ajaxJsonScheduleOption') . '",
				data: $("form").serialize(),
				success: function(data) {
					$("#SchedulePackageId").html(data.schedule_package_option);
					$("#SchedulePackageShiftId").html(data.schedule_package_shift_option);
					$("#detail_div").html(data.allocation_request_detail_view);
				},
			});
		',
	)); ?>

	<?php echo CHtml::dropDownList('SchedulePackageId', false, array(), array(
		'empty' => '-- Pilih Paket Jadwal --',
		'onchange' => '
			 $.ajax({
				type: "POST",
				dataType: "JSON",
				url: "' . CController::createUrl('ajaxJsonSchedulePackageShiftOption') . '",
				data: $("form").serialize(),
				success: function(data) {
					$("#SchedulePackageShiftId").html(data.schedule_package_shift_option);
					$("#detail_div").html(data.allocation_request_detail_view);
				},
			});
		',
	)); ?>
	
	<?php echo CHtml::dropDownList('SchedulePackageShiftId', false, array(), array(
		'empty' => '-- Pilih Waktu Utama --',
		'onchange' => '
			 $.ajax({
				type: "POST",
				url: "' . CController::createUrl('ajaxHtmlRequestDetails') . '",
				data: $("form").serialize(),
				success: function(data) {
					$("#detail_div").html(data);
				},
			});
		',
	)); ?>
	
</div>

<div id="detail_div">
	<?php $this->renderPartial('_detailRequest', array('allocationRequestDetails' => $allocationRequestDetails)); ?>
</div>

<div>
	<?php echo CHtml::submitButton('Add to New Class', array('name' => 'AddNew')); ?>
	<?php echo CHtml::submitButton('Add to Existing Class', array('name' => 'AddExisting')); ?>
</div>

<?php echo CHtml::endForm(); ?>