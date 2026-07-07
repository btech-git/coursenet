<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'shift-package-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model, 'category'); ?>
		<?php echo $form->dropDownList($model,'shift_package_category_id', CHtml::listData(ShiftPackageCategory::model()->findAll(), 'id', 'name'), array(
			'empty' => '--Select Category--'
		)); ?>
		<?php echo $form->error($model, 'shift_package_category_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'code'); ?>
		<?php echo $form->textField($model, 'code', array('size'=>20, 'maxlength'=>20)); ?>
		<?php echo $form->error($model, 'code'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'Total Shift'); ?>
		<?php echo $form->textField($model, 'shift_length'); ?>
		<?php echo $form->error($model, 'shift_length'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'shift_id'); ?>
		<?php echo $form->dropDownList($model,'shift_id', CHtml::listData(Shift::model()->findAll(array(
					'condition'=>'id % 2 =1',
				)), 'id', 'description'), array(
					'empty' => '--Select Shift--'
		)); ?>
		<?php echo $form->error($model, 'shift_id'); ?>
	</div>

	<div class="row" style="float:left;">
		<?php echo CHtml::label('Monday', false); ?>
		<?php echo $form->checkBox($model, 'is_monday'); ?>
		<?php echo $form->error($model, 'is_monday'); ?>
		
	</div>

	<div class="row" style="float:left; margin-left: 10px;">
		<?php echo CHtml::label('Tuesday', false); ?>
		<?php echo $form->checkBox($model, 'is_tuesday'); ?>
		<?php echo $form->error($model, 'is_tuesday'); ?>
	</div>

	<div class="row" style="float:left; margin-left: 10px;">
		<?php echo CHtml::label('Wednesday', false); ?>
		<?php echo $form->checkBox($model, 'is_wednesday'); ?>
		<?php echo $form->error($model, 'is_wednesday'); ?>
	</div>

	<div class="row" style="float:left; margin-left: 10px;">
		<?php echo CHtml::label('Thursday', false); ?>
		<?php echo $form->checkBox($model, 'is_thursday'); ?>
		<?php echo $form->error($model, 'is_thursday'); ?>
	</div>

	<div class="row" style="float:left; margin-left: 10px;">
		<?php echo CHtml::label('Friday', false); ?>
		<?php echo $form->checkBox($model, 'is_friday'); ?>
		<?php echo $form->error($model, 'is_friday'); ?>
	</div>

	<div class="row" style="float:left; margin-left: 10px;">
		<?php echo CHtml::label('Saturday', false); ?>
		<?php echo $form->checkBox($model, 'is_saturday'); ?>
		<?php echo $form->error($model, 'is_saturday'); ?>
	</div>

	<div class="row" style="float:left; margin-left: 10px;">
		<?php echo CHtml::label('Sunday', false); ?>
		<?php echo $form->checkBox($model, 'is_sunday'); ?>
		<?php echo $form->error($model, 'is_sunday'); ?>
	</div>
	<div style="clear: both;"></div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->