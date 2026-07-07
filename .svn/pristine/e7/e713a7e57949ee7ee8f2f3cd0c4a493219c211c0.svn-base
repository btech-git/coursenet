<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'schedule-package-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model->schedulePackage); ?>
	
	<div class="row">
		<?php echo CHtml::label('Schedule Package #', false); ?>
		<?php //echo CHtml::encode($model->schedulePackage->getCodeNumber(SchedulePackage::CN_CONSTANT)); ?>
		<?php echo $form->textField($model->schedulePackage, 'code', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($model->schedulePackage, 'code'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model->schedulePackage, 'name'); ?>
		<?php echo $form->textField($model->schedulePackage, 'name', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($model->schedulePackage, 'name'); ?>
	</div>
	
	
	<div class="row">
		<?php echo $form->labelEx($model->schedulePackage, 'material_id'); ?>
		<?php if($model->schedulePackage->isNewRecord): ?>
			<?php echo $form->dropDownList($model->schedulePackage,'material_id',
			 CHtml::listData(Material::model()->findAll('id NOT IN (SELECT material_id FROM tblcn_material WHERE material_id IS NOT NULL)'),'id','name'),
			 array(
			   'prompt'=>'-- Pilih Materi --',
				 'onchange' => '
					 $.ajax({
						type: "POST",
						dataType: "JSON",
						url: "' . CController::createUrl('ajaxJsonRemaining', array('id' => $model->schedulePackage->id)) . '",
						data: $("form").serialize(),
						success: function(data) {
							$("#remaining").html(data.remaining);
							$("#courseLength").html(data.courseLength);
						},
					});
				',
// $.ajax({
//						type: "POST",
//						url: "' . CController::createUrl('selectMaterial') . '",
//						data: $("form").serialize(),
//						success: function(data) {
//							$("#SchedulePackage_shift_package_id").html(data);
//							$("#detail_div").html("");
//						},
//					});
			 )
			); ?>
			<?php echo $form->error($model->schedulePackage, 'material_id'); ?>
		<?php else: ?>
			<?php echo CHtml::encode(CHtml::value($model->schedulePackage, 'material.name')); ?>
		<?php endif; ?>
	</div>
	
	<?php $courseLength = empty($model->schedulePackage->material->course_length) ? 0 : $model->schedulePackage->material->course_length ; ?>
	<div>
		Course Length:
		<span id="courseLength">
			<?php echo $courseLength; ?>
		</span>
	</div>
	

	<?php $remaining = empty($model->schedulePackage->material->course_length) ? 0 : ceil($model->schedulePackage->material->course_length /$model->schedulePackage->shift_length); ?>
	<div>
		Subject Capacity:
		<span id="remaining">
			<?php echo $remaining; ?>
		</span>
	</div>
	
	<?php $shifts = Shift::model()->findAll(); ?>
	
	<div class="row">
		<?php echo CHtml::label('Shift:', false); ?>
		<?php foreach ($model->shifts as $i => $shift): ?>
		
			<div>
				<?php echo CHtml::activeCheckBox($shift, "[$i]shift_id", array(
					'value' => $shifts[$i]->id,
				)); ?>
				<?php echo CHtml::label($shifts[$i]->shiftDesc, CHtml::activeId($shift, "[$i]shift_id"), array('style' => 'display: inline')); ?>
			</div>
			
		<?php endforeach; ?>
	</div>
	
	<div class="row">
		<?php echo $form->labelEx($model->schedulePackage, 'shift_length'); ?>
		<?php echo $form->dropDownList($model->schedulePackage,'shift_length', array(2 => '2', 4 => '4'), 
			 array(
//			   'prompt'=>'-- Pilih Materi --',
				 'onchange' => '
					 $.ajax({
						type: "POST",
						dataType: "JSON",
						url: "' . CController::createUrl('ajaxJsonRemaining', array('id' => $model->schedulePackage->id)) . '",
						data: $("form").serialize(),
						success: function(data) {
							$("#remaining").html(data.remaining);
						},
					});
				',
			)); ?>
		<?php echo $form->error($model->schedulePackage, 'shift_length'); ?>
	</div>
	
	<div class="row" style="float:left;">
		<?php echo CHtml::label('Monday', false); ?>
		<?php echo $form->checkBox($model->schedulePackage, 'is_monday'); ?>
		<?php echo $form->error($model->schedulePackage, 'is_monday'); ?>
		
	</div>

	<div class="row" style="float:left; margin-left: 10px;">
		<?php echo CHtml::label('Tuesday', false); ?>
		<?php echo $form->checkBox($model->schedulePackage, 'is_tuesday'); ?>
		<?php echo $form->error($model->schedulePackage, 'is_tuesday'); ?>
	</div>

	<div class="row" style="float:left; margin-left: 10px;">
		<?php echo CHtml::label('Wednesday', false); ?>
		<?php echo $form->checkBox($model->schedulePackage, 'is_wednesday'); ?>
		<?php echo $form->error($model->schedulePackage, 'is_wednesday'); ?>
	</div>

	<div class="row" style="float:left; margin-left: 10px;">
		<?php echo CHtml::label('Thursday', false); ?>
		<?php echo $form->checkBox($model->schedulePackage, 'is_thursday'); ?>
		<?php echo $form->error($model->schedulePackage, 'is_thursday'); ?>
	</div>

	<div class="row" style="float:left; margin-left: 10px;">
		<?php echo CHtml::label('Friday', false); ?>
		<?php echo $form->checkBox($model->schedulePackage, 'is_friday'); ?>
		<?php echo $form->error($model->schedulePackage, 'is_friday'); ?>
	</div>

	<div class="row" style="float:left; margin-left: 10px;">
		<?php echo CHtml::label('Saturday', false); ?>
		<?php echo $form->checkBox($model->schedulePackage, 'is_saturday'); ?>
		<?php echo $form->error($model->schedulePackage, 'is_saturday'); ?>
	</div>

	<div class="row" style="float:left; margin-left: 10px;">
		<?php echo CHtml::label('Sunday', false); ?>
		<?php echo $form->checkBox($model->schedulePackage, 'is_sunday'); ?>
		<?php echo $form->error($model->schedulePackage, 'is_sunday'); ?>
	</div>
	<div style="clear: both;"></div>
	

<!--	<div class="row">
		<?php //echo $form->labelEx($model->schedulePackage, 'material_id'); ?>
		<?php //echo $form->dropDownList($model->schedulePackage,'material_id', CHtml::listData(Material::model()->findAll('id NOT IN (SELECT material_id FROM tblcn_material WHERE material_id IS NOT NULL)'), 'id', 'name'), array(
//			'empty' => '--Pilih Materi--'
//		)); ?>
		<?php //echo $form->error($model->schedulePackage, 'material_id'); ?>
	</div>-->

<!--	<div class="row">
		<?php //echo $form->labelEx($model->schedulePackage, 'shift_package_id'); ?>
		<?php //echo $form->dropDownList($model->schedulePackage,'shift_package_id', CHtml::listData(ShiftPackage::model()->findAll(), 'id', 'shiftDetail'), array(
//			'empty' => '--Pilih Waktu Utama--',
//			
//		)); ?>
		<?php //echo $form->error($model->schedulePackage, 'shift_package_id'); ?>
	</div>-->
	
	<div>
		<?php echo CHtml::button('Tambah Subject', array(
			'name' => 'subject-detail',
			'onclick' => CHtml::ajax(array(
				'type' => 'POST',
				'url' => CController::createUrl('ajaxAddDetail', array('id' => $model->schedulePackage->id)),
				'success' => 'function(html){
					$("#detail_div").html(html);
				}'
			))
		)); ?>
	</div>
		
	<div id="detail_div">
		<?php $this->renderPartial('_detail_subject', array(
				'model' => $model,
			));
		?>
	</div>
	

	<div class="row">
		<?php echo $form->labelEx($model->schedulePackage, 'is_inactive'); ?>
		<?php echo $form->dropDownList($model->schedulePackage,'is_inactive', array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
		<?php echo $form->error($model->schedulePackage, 'is_inactive'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->schedulePackage->isNewRecord ? 'Create' : 'Save', array(
			'name'=>'Submit', 
			'confirm'=>'Are you sure you want to save?'
			)); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->