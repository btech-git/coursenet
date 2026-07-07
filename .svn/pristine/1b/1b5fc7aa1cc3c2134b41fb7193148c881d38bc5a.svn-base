<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'material-subject-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>
	
	<div class="row">
		<?php echo $form->labelEx($model, 'material_id'); ?>
		<?php echo $form->dropDownList($model,'material_id', CHtml::listData(Material::model()->findAll('id NOT IN (SELECT material_id FROM tblcn_material WHERE material_id IS NOT NULL)'), 'id', 'name'), array(
			'empty' => '--Pilih Materi--',
			
		)); ?>
		<?php echo $form->error($model, 'material_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'subject'); ?>
		<?php echo $form->textArea($model, 'subject', array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model, 'subject'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'class_number'); ?>
		<?php echo $form->textField($model, 'class_number'); ?>
		<?php echo $form->error($model, 'class_number'); ?>
	</div>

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