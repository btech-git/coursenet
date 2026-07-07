<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'material-gallery-form',
	'enableAjaxValidation'=>false,
	'htmlOptions' => array(
		'enctype' => 'multipart/form-data'
	),
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>
	<?php echo $form->hiddenField($model, 'material_id'); ?>
	
	<?php if ($model->isNewRecord): ?>
		<div class="formLabel"><?php echo CHtml::label('New Image: ', FALSE); ?></div>
		<div class="formInput"><?php echo CHtml::fileField('file');	// by this we can upload image?>  </div>
		<div class="formError"><?php echo CHtml::error($model, 'file'); ?></div>
		
		<?php else: ?>
		<div class="formLabel"><?php echo CHtml::label('Image: ', FALSE). $model->file_extension; ?></div>
		<div class="formInput"><?php echo CHtml::fileField('file');	// by this we can upload image?></div>
		<div class="formError"><?php echo CHtml::error($model, 'file'); ?></div>
		
	<?php endif; ?>

	<div class="row">
		<?php echo $form->labelEx($model, 'is_inactive'); ?>
		<?php echo $form->dropDownList($model,'is_inactive', array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
		<?php echo $form->error($model, 'is_inactive'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->