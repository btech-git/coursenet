<?php
/* @var $this MaterialController */
/* @var $model Material */
/* @var $form CActiveForm */
?>

<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'material-form',
	'enableAjaxValidation'=>false,
	'htmlOptions' => array(
		'enctype' => 'multipart/form-data'
	),
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($materialComponent->material); ?>

	<div class="row">
		<?php echo $form->labelEx($materialComponent->material, 'category'); ?>
		<?php echo $form->dropDownList($materialComponent->material,'material_id', CHtml::listData(Material::model()->findAll(array('condition' => 'material_id IS NULL')), 'id', 'name'), array(
			'empty' => '--Select Category--'
		)); ?>
		<?php echo $form->error($materialComponent->material,'material_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($materialComponent->material,'code'); ?>
		<?php echo $form->textField($materialComponent->material,'code',array('size'=>60,'maxlength'=>60)); ?>
		<?php echo $form->error($materialComponent->material,'code'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($materialComponent->material,'name'); ?>
		<?php echo $form->textField($materialComponent->material,'name',array('size'=>60,'maxlength'=>60)); ?>
		<?php echo $form->error($materialComponent->material,'name'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($materialComponent->material,'Total Shift'); ?>
		<?php echo $form->textField($materialComponent->material,'course_length'); ?>
		<?php echo $form->error($materialComponent->material,'course_length'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($materialComponent->material,'description'); ?>
		<?php $this->widget('cleditor.ECLEditor', array('model' => $materialComponent->material, 'attribute' => "description", 'options' => array('width' => 650, 'height' => 300))); ?>
		<?php echo $form->error($materialComponent->material,'description'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($materialComponent->material,'outline'); ?>
		<?php $this->widget('cleditor.ECLEditor', array('model' => $materialComponent->material, 'attribute' => "outline", 'options' => array('width' => 650, 'height' => 300))); ?>
		<?php echo $form->error($materialComponent->material,'outline'); ?>
	</div>
	
	<div class="row">
		<?php echo $form->labelEx($materialComponent->material, 'price'); ?>
		<?php echo $form->textField($materialComponent->material, 'price', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($materialComponent->material, 'price'); ?>
	</div>
	
	<?php if ($materialComponent->material->isNewRecord): ?>
		<div class="formLabel"><?php echo CHtml::label('New Image: ', FALSE); ?></div>
		<div class="formInput"><?php echo CHtml::fileField('file');	// by this we can upload image?>  </div>
		<div class="formError"><?php echo CHtml::error($materialComponent->material, 'file'); ?></div>
		
	<?php else: ?>
		<div class="formLabel"><?php echo CHtml::label('Image: ', FALSE).$materialComponent->material->file_extension; ?></div>
		<div class="formInput"><?php echo CHtml::fileField('file');	// by this we can upload image?></div>
		<div class="formError"><?php echo CHtml::error($materialComponent->material, 'file'); ?></div>
		
	<?php endif; ?>
		
<!--	<div>
		<?php 
//		echo CHtml::button('Tambah Subject', array(
//			'name' => 'subject-detail',
//			'onclick' => CHtml::ajax(array(
//				'type' => 'POST',
//				'url' => CController::createUrl('ajaxAddDetail', array('id' => $materialComponent->material->id)),
//				'success' => 'function(html){
//					$("#detail_div").html(html);
//				}'
//			))
//		)); ?>
	</div>-->
		
<!--	<div id="detail_div">
		<?php 
//		$this->renderPartial('_detail_subject', array(
//				'materialComponent' => $materialComponent,
//			));
//		?>
	</div>-->
		
	
	<div class="row">
		<?php echo $form->labelEx($materialComponent->material,'is_inactive'); ?>
			<?php echo $form->dropDownList($materialComponent->material,'is_inactive', array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
		<?php echo $form->error($materialComponent->material,'is_inactive'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($materialComponent->material->isNewRecord ? 'Create' : 'Save', array(
			'name'=>'Submit', 
			'confirm'=>'Are you sure you want to save?'
		)); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->