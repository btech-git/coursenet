<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'program-form',
	'enableAjaxValidation'=>false,
	'htmlOptions' => array(
		'enctype' => 'multipart/form-data'
	),
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model, 'name'); ?>
		<?php echo $form->textField($model, 'name', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'name'); ?>
	</div>
	
	<div class="row">
		<?php echo $form->labelEx($model, 'price'); ?>
		<?php echo $form->textField($model, 'price', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'price'); ?>
	</div>
	
	<div class="row">
		<?php echo $form->labelEx($model, 'note'); ?>
		<?php $this->widget('cleditor.ECLEditor', array('model' => $model, 'attribute' => "note", 'options' => array('width' => 650, 'height' => 300))); ?>
		<?php echo $form->error($model, 'note'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'description'); ?>
		<?php $this->widget('cleditor.ECLEditor', array('model' => $model, 'attribute' => "description", 'options' => array('width' => 650, 'height' => 300))); ?>
		<?php echo $form->error($model, 'description'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'curriculum'); ?>
		<?php $this->widget('cleditor.ECLEditor', array('model' => $model, 'attribute' => "curriculum", 'options' => array('width' => 650, 'height' => 300))); ?>
		<?php echo $form->error($model, 'curriculum'); ?>
	</div>
	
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