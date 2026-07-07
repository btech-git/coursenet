<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'allocation-request-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model->header); ?>
	
	<div class="row">
		<?php echo CHtml::label('Allocation Request #', false); ?>
		<?php echo CHtml::encode($model->header->getCodeNumber(AllocationRequest::CN_CONSTANT)); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Tanggal', false); ?>
		<?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", $model->header->date)); ?>
	</div>

	<div class="row">
		<?php echo CHtml::label('Material', false); ?>
		<?php if ($model->header->isNewRecord): ?>
			<?php echo CHtml::dropDownList('material_id',false, CHtml::listData(Material::model()->findAll('id NOT IN (SELECT material_id FROM tblcn_material WHERE material_id IS NOT NULL)'), 'id', 'name'), array(
				'empty' => '--Pilih Materi--',
				 'onchange' => '
						 $.ajax({
							type: "POST",
							url: "' . CController::createUrl('selectMaterial') . '",
							data: $("form").serialize(),
							success: function(data) {
								$("#schedule_package_id").html(data);
								$("#AllocationRequest_schedule_package_shift_id_main").html("");
								$("#AllocationRequest_schedule_package_shift_id_alternative").html("");
							},
						});
					',
			)); ?>
		<?php else: ?>
			<?php echo CHtml::encode($model->header->schedulePackageShiftIdMain->schedulePackage->material->name); ?>
		<?php endif;?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Schedule Package', false); ?>
		<?php if ($model->header->isNewRecord): ?>
			<?php echo CHtml::dropDownList('schedule_package_id',false, array(), array(
				'empty' => '--Pilih Paket Jadwal--',
				 'onchange' => '
						 $.ajax({
							type: "POST",
							url: "' . CController::createUrl('selectSchedulePackage') . '",
							data: $("form").serialize(),
							success: function(data) {
								$("#AllocationRequest_schedule_package_shift_id_main").html(data);
								$("#AllocationRequest_schedule_package_shift_id_alternative").html(data);
							},
						});
					',
			)); ?>
		<?php else: ?>
			<?php echo CHtml::encode($model->header->schedulePackageShiftIdMain->schedulePackage->schedulePackageDescription); ?>
		<?php endif;?>
	</div>
	
	<div class="row">
		<?php echo $form->labelEx($model->header, 'schedule_package_shift_id_main'); ?>
		<?php if ($model->header->isNewRecord): ?>
			<?php echo $form->dropDownList($model->header,'schedule_package_shift_id_main', array(), array(
				'empty' => '--Pilih Waktu Utama--',
				 'ajax' => array(
								 'type'=>'POST',
								 'url'=>CController::createUrl('allocationRequest/selectShiftMain'), 
								 'update'=>'#'.CHtml::activeId($model->header,'schedule_package_shift_id_alternative'), 
								 'beforeSend'=>'function() { 
								   $("#AllocationRequest_schedule_package_shift_id_alternative").find("option").remove();
								 }', 
							)
			)); ?>
			<?php echo $form->error($model->header, 'schedule_package_shift_id_main'); ?>
		<?php else: ?>
			<?php echo CHtml::encode($model->header->schedulePackageShiftIdMain->schedulePackageShiftDetail); ?>
		<?php endif;?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model->header, 'schedule_package_shift_id_alternative'); ?>
		<?php if ($model->header->isNewRecord): ?>
			<?php echo $form->dropDownList($model->header,'schedule_package_shift_id_alternative', array(), array(
				'empty' => '--Pilih Waktu Alternatif--'
			)); ?>
			<?php echo $form->error($model->header, 'schedule_package_shift_id_alternative'); ?>
		<?php else: ?>
			<?php echo CHtml::encode($model->header->schedulePackageShiftIdAlternative->schedulePackageShiftDetail); ?>
		<?php endif;?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Installment / Cash', false); ?>
		<?php echo $form->dropDownList($model->header,'is_installment', array(ActiveRecord::ACTIVE => 'Cash', ActiveRecord::INACTIVE => 'Installment')); ?>
		<?php echo $form->error($model->header, 'is_installment'); ?>
	</div>
	
	<div class="row">
		
		<?php echo CHtml::label('Promosi', false); ?>
		<?php echo $form->dropDownList($model->header,'promotion_id', CHtml::listData(Promotion::model()->findAll(), 'id', 'name'), array(
			'empty' => '--Pilih Promosi--',
			'onchange' => '
							$.ajax({
							type: "POST",
							url: "' . CController::createUrl('ajaxHtmlResetDetail', array('id' => $model->header->id)) . '",
							data: $("form").serialize(),
							success: function(html) {
								$("#detail_div").html(html);
								$.ajax({
									type: "POST",
									dataType: "JSON",
									url: "' . CController::createUrl('ajaxJsonRemaining', array('id' => $model->header->id)) . '",
									data: $("form").serialize(),
									success: function(data) {
										$("#remaining").html(data.remaining);
									},
								});
							},
						});
						',
		)); ?>
		<?php echo $form->error($model->header, 'promotion_id'); ?>
	</div>
	<?php if ($model->header->isNewRecord): ?>
		<?php $remaining = empty($model->header->promotion->number_of_student) ? 0 : $model->header->promotion->number_of_student; ?>
	<?php else: ?>
		<?php $remaining = empty($model->header->promotion->number_of_student) ? 0 : $model->header->promotion->number_of_student - count($model->details); ?>
	<?php endif; ?>
	<div>
		Remaining:
		<span id="remaining">
			<?php echo $remaining; ?>
		</span>
	</div>
	
	<hr />

	<div class="row">
		
		<?php echo CHtml::button('Add Student', array('name' => 'Search', 'class' => 'btn_blue', 'onclick' => '$("#search-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#search-dialog").dialog("open"); return false; }')); ?>
		<?php echo CHtml::hiddenField('UserId'); ?>
	</div>

	<div id="detail_div">
		<?php $this->renderPartial('_detail', array('model' => $model)); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?', 'class' => 'btn_blue')); ?>
	</div>
	
	<div id="link">
		<?php echo CHtml::link('Cancel', array('admin')); ?>
	</div>
	

<?php $this->endWidget(); ?>

</div><!-- form -->


<div>
	<?php
	$this->beginWidget('zii.widgets.jui.CJuiDialog', array(
		'id' => 'search-dialog',
		// additional javascript options for the dialog plugin
		'options' => array(
			'title' => 'Student',
			'autoOpen' => false,
			'width' => 'auto',
			'modal' => true,
		),
	));
	?>

	<?php
	$this->widget('zii.widgets.grid.CGridView', array(
		'id' => 'sale-grid',
		'dataProvider' => $userDataProvider,
		'filter' => $user,
		'selectionChanged' => 'js:function(id) {
			$("#UserId").val($.fn.yiiGridView.getSelection(id));
			$("#search-dialog").dialog("close");
			$.ajax({
				type: "POST",
				url: "' . CController::createUrl('ajaxHtmlAddUser', array('id' => $model->header->id,)) . '",
				data: $("form").serialize(),
				success: function(html) { 
					$("#detail_div").html(html); 
					$.ajax({
						type: "POST",
						dataType: "JSON",
						url: "' . CController::createUrl('ajaxJsonRemaining', array('id' => $model->header->id)) . '",
						data: $("form").serialize(),
						success: function(data) {
							
							$("#remaining").html(data.remaining);
						},
					});
				
				},
			});
		}',
		'columns' => array(
			'id',
			'email',
			'information.full_name',
			'userCategory.name'
		),
	));
	?>

	<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
</div>