<div class="wide form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'action'=>Yii::app()->createUrl($this->route),
	'method'=>'get',
)); ?>

	<div class="row">
		<?php echo $form->label($model, 'id'); ?>
		<?php echo $form->textField($model, 'id'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'code'); ?>
		<?php echo $form->textField($model, 'code', array('size'=>20, 'maxlength'=>20)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'shift_length'); ?>
		<?php echo $form->textField($model, 'shift_length'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'shift_id'); ?>
		<?php echo $form->textField($model, 'shift_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'shift_package_category_id'); ?>
		<?php echo $form->textField($model, 'shift_package_category_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'is_monday'); ?>
		<?php echo $form->textField($model, 'is_monday'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'is_tuesday'); ?>
		<?php echo $form->textField($model, 'is_tuesday'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'is_wednesday'); ?>
		<?php echo $form->textField($model, 'is_wednesday'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'is_thursday'); ?>
		<?php echo $form->textField($model, 'is_thursday'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'is_friday'); ?>
		<?php echo $form->textField($model, 'is_friday'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'is_saturday'); ?>
		<?php echo $form->textField($model, 'is_saturday'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'is_sunday'); ?>
		<?php echo $form->textField($model, 'is_sunday'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton('Search'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- search-form -->