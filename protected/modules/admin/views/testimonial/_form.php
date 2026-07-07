<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'testimonial-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model, 'company'); ?>
		<?php echo $form->textField($model, 'company', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'company'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'description'); ?>
		<?php $this->widget('cleditor.ECLEditor', array('model' => $model, 'attribute' => "description", 'options' => array('width' => 650, 'height' => 300))); ?>
		<?php echo $form->error($model, 'description'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'user_id'); ?>
		<?php echo $form->textField($model, 'user_id', array(
			'onclick' => '$("#user-dialog").dialog("open"); return false;',
			'onkeypress' => 'if (event.keyCode == 13){
				$("#user-dialog").dialog("open"); return false;
			}',
		)); ?>
		<?php echo $form->error($model, 'user_id'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Name: ', FALSE); ?>
		<span id="full_name_span">
			<?php echo CHtml::encode(CHtml::value($model, 'user.information.full_name')); ?>
		</span>
		
		<?php echo CHtml::label('Email: ', FALSE); ?>
		<span id="email_span">
			<?php echo CHtml::encode(CHtml::value($model, 'user.email')); ?>
		</span>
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

<?php 
	$this->beginWidget('zii.widgets.jui.CJuiDialog', array(
		'id' => 'user-dialog',
		'options' => array(
			'title' => 'User',
			'width' => 'auto',
			'autoOpen' => false,
			'modal' => TRUE
		)
	));
?>

	<?php $this->widget('zii.widgets.grid.CGridView', array(
		'id' => 'user-grid',
		'dataProvider' => $userDataProvider,
		'filter' => $user,
		'selectionChanged' => 'js:function(id){
			$("#'. CHtml::activeId($model, 'user_id'). '").val($.fn.yiiGridView.getSelection(id));
			$("#user-dialog").dialog("close");
			$.ajax({
				type: "POST",
				dataType: "JSON",
				url: "'. CController::createUrl('ajaxJsonUser'). '",
				data: $("#'. CHtml::activeId($model, 'user_id').'").serialize(),
				success: function(data){
					$("#full_name_span").html(data.fullName);
					$("#email_span").html(data.email);
				}
			});
		}',
		'columns' => array(
			array(
				'header' => 'Full Name',
				'name' => 'fullName',
				'filter' => CHtml::activeTextField($user, 'fullName'),
				'value' => 'CHtml::value($data, "information.full_name")'
			),
			'email',
			array(
				'header' => 'Category',
				'name' => 'user_category_id',
				'filter' => CHtml::activeDropDownList($user, 'user_category_id', 
					CHtml::listData(UserCategory::model()->findAll(), 'id', 'name'), array(
						'empty' => '-Select Category-'
					)),
				'value' => 'CHtml::value($data, "userCategory.name")'
			),
		)
	)); ?>

<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>