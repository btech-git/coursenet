<?php
/* @var $this JournalController */
/* @var $model Journal */
/* @var $form CActiveForm */
?>

<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'journal-form',
	'method' => 'POST',
	'htmlOptions' => array(
		'enctype' => 'multipart/form-data'
	),
	// Please note: When you enable ajax validation, make sure the corresponding
	// controller action is handling ajax validation correctly.
	// There is a call to performAjaxValidation() commented in generated controller code.
	// See class documentation of CActiveForm for details on this.
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo CHtml::label('Journal Category', false); ?>
		<?php echo $form->dropDownList($model,'journal_category_id', CHtml::listData(JournalCategory::model()->findAll(), 'id', 'name'), array(
			'empty' => '--Select Category--'
		)); ?>
		<?php echo $form->error($model,'journal_category_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'title'); ?>
		<?php echo $form->textField($model,'title',array('size'=>60,'maxlength'=>100)); ?>
		<?php echo $form->error($model,'title'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'description'); ?>
		<?php $this->widget('cleditor.ECLEditor', array('model' => $model, 'attribute' => "description", 'options' => array('width' => 650, 'height' => 300))); ?>
		<?php echo $form->error($model,'description'); ?>
	</div>
	
	<?php if ($model->isNewRecord): ?>
		<div class="row">
			<?php echo CHtml::label('New Image: ', FALSE); ?>
			<?php echo CHtml::fileField('file');	// by this we can upload image?>
			<?php echo CHtml::error($model, 'file'); ?>
		</div>
	
	<?php else: ?>
		<div class="row">
			<?php echo CHtml::label('Image: ', FALSE). $model->file_extension; ?>
			<?php echo CHtml::fileField('file');	// by this we can upload image?>
			<?php echo CHtml::error($model, 'file'); ?>
		</div>
	
	<?php endif; ?>
	
	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->