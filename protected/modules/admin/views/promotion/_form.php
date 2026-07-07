<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'promotion-form',
	'enableAjaxValidation'=>false,
	'htmlOptions' => array(
		'enctype' => 'multipart/form-data'
	),
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model, 'code'); ?>
		<?php echo $form->textField($model, 'code', array('size'=>10, 'maxlength'=>10)); ?>
		<?php echo $form->error($model, 'code'); ?>
	</div>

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
		<?php echo $form->labelEx($model, 'number_of_student'); ?>
		<?php echo $form->textField($model, 'number_of_student'); ?>
		<?php echo $form->error($model, 'number_of_student'); ?>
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
		<?php echo $form->labelEx($model, 'description'); ?>
		<?php echo $form->textArea($model, 'description', array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model, 'description'); ?>
	</div>
	
	<div class="row">
		<?php echo $form->labelEx($model, 'material_id'); ?>
		<?php echo $form->dropDownList($model,'material_id', CHtml::listData(Material::model()->findAll('id NOT IN (SELECT material_id FROM tblcn_material WHERE material_id IS NOT NULL)'), 'id', 'name'), array(
			'empty' => '--Pilih Materi--'
		)); ?>
		<?php echo $form->error($model, 'material_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'shift_package_id'); ?>
		<?php echo $form->dropDownList($model,'shift_package_id', CHtml::listData(ShiftPackage::model()->findAll(), 'id', 'shiftDetail'), array(
			'empty' => '--Pilih Waktu Utama--'
		)); ?>
		<?php echo $form->error($model, 'shift_package_id'); ?>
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