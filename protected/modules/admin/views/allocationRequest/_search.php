<div class="wide form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'action'=>Yii::app()->createUrl($this->route),
	'method'=>'get',
)); ?>

	<div class="row">
		<?php echo $form->label($model, 'id'); ?>
		<?php echo $form->textField($model, 'id'); ?>
	</div>
	


<!--	<div class="row">
		<?php //echo $form->label($model, 'allocationRequest.material_id'); ?>
		<?php //echo $form->textField($model, 'allocationRequest.material_id'); ?>
	</div>

	<div class="row">
		<?php //echo $form->label($model, 'shift_package_id_main'); ?>
		<?php// echo $form->textField($model, 'shift_package_id_main'); ?>
	</div>

	<div class="row">
		<?php //echo $form->label($model, 'shift_package_id_alternative'); ?>
		<?php //echo $form->textField($model, 'shift_package_id_alternative'); ?>
	</div>-->

	<div class="row">
		<?php echo $form->label($model, 'is_inactive'); ?>
		<?php echo $form->textField($model, 'is_inactive'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton('Search'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- search-form -->