<?php
/* @var $this UserController */
/* @var $model User */
/* @var $form CActiveForm */
?>


<script type="text/javascript">
	
    window.onload = function() {
		
		var tmp = document.getElementById("<?php echo CHtml::activeId($model,'user_category_id'); ?>").value;
      
		if(tmp==3)
		{
			document.getElementById("detail_div_student").style.visibility = "visible";	
			document.getElementById("detail_div_instructor").style.display = "none";	
			
		}else if(tmp==2)
		{
			document.getElementById("detail_div_student").style.display = "none";	
			document.getElementById("detail_div_instructor").style.visibility = "visible";
		}
		else
		{
			document.getElementById("detail_div_student").style.display = "none";	
			document.getElementById("detail_div_instructor").style.display = "none";
		}
	
    };
	
	function check() {
		
		for (i = 1; i < 7; i++) 
		{
			for (j = 0; j < 7; j++) 
			{
				document.getElementById('WorkdaysList_' + i +'_' + j).checked = true;
			}
		}
		
		
	}	
	
	function uncheck() {
		
		for (i = 1; i < 7; i++) 
		{
			for (j = 0; j < 7; j++) 
			{
				document.getElementById('WorkdaysList_' + i +'_' + j).checked = false;
			}
		}
		
		
	}
</script>

<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'user-form',
	// Please note: When you enable ajax validation, make sure the corresponding
	// controller action is handling ajax validation correctly.
	// There is a call to performAjaxValidation() commented in generated controller code.
	// See class documentation of CActiveForm for details on this.
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>
	<?php echo $form->errorSummary($information); ?>

<div class="row">
		<?php echo $form->labelEx($model,'user_category_id'); ?>
		<?php echo $form->dropDownList($model,'user_category_id', CHtml::listData(UserCategory::model()->findAll(), 'id', 'name'), array(
			'empty' => '--Select Category--',
			'onchange' => '
				if ($(this).val() == 2) 
				{
					$("#detail_div_instructor").show(); 
					$("#detail_div_student").hide();
				}
				else if($(this).val() == 3)
				{
					$("#detail_div_instructor").hide(); 
					$("#detail_div_student").show();
				}
				else
				{
					$("#detail_div_instructor").hide(); 
					$("#detail_div_student").hide();
				}
			',
		)); ?>
		<?php echo $form->error($model,'user_category_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'username'); ?>
		<?php echo $form->textField($model,'email',array('size'=>60,'maxlength'=>60)); ?>
		<?php echo $form->error($model,'email'); ?>
	</div>
	
	<?php if (!$model->isNewRecord): ?>
		<div class="row">
			<?php echo $form->labelEx($model,'current_password'); ?>
			<?php echo $form->passwordField($model,'current_password',array('size'=>32,'maxlength'=>32)); ?>
			<?php echo $form->error($model,'current_password'); ?>
		</div>
	<?php endif; ?>

	<div class="row">
		<?php echo $form->labelEx($model,'new_password'); ?>
		<?php echo $form->passwordField($model,'new_password',array('size'=>32,'maxlength'=>32)); ?>
		<?php echo $form->error($model,'new_password'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'confirm_password'); ?>
		<?php echo $form->passwordField($model,'confirm_password',array('size'=>32,'maxlength'=>32)); ?>
		<?php echo $form->error($model,'confirm_password'); ?>
	</div>
	
	<div class="row">
		<?php echo $form->labelEx($information,'full_name'); ?>
		<?php echo $form->textField($information,'full_name',array('size'=>60,'maxlength'=>60)); ?>
		<?php echo $form->error($information,'full_name'); ?>
		
	</div>
	
	
	<div class="row">
				<?php echo CHtml::label('Tanggal Lahir', false); ?>
				<?php
				$this->widget('zii.widgets.jui.CJuiDatePicker', array(
					'model' => $information,
					'attribute' => 'date_of_birth',
					// additional javascript options for the date picker plugin
					'options' => array(
						'dateFormat' => 'yy-mm-dd',
						'changeMonth'=>true,
						'changeYear'=>true,
						'yearRange' => 'c-70:c',
					),
					'htmlOptions' => array(
						'readonly' => true,
					),
				));
				?>
				<?php echo CHtml::error($information, 'date_of_birth'); ?>
	</div>
	
	<div class="row">
		<?php echo $form->labelEx($information,'address'); ?>
		<?php echo $form->textArea($information,'address', array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($information,'address'); ?>
	</div>
	
	<div class="row">
		<?php echo $form->labelEx($information,'phone'); ?>
		<?php echo $form->textField($information,'phone',array('size'=>60,'maxlength'=>60)); ?>
		<?php echo $form->error($information,'phone'); ?>
	</div>
	
	<div class="row">
		<?php echo $form->labelEx($information,'mobile_phone'); ?>
		<?php echo $form->textField($information,'mobile_phone',array('size'=>60,'maxlength'=>60)); ?>
		<?php echo $form->error($information,'mobile_phone'); ?>
	</div>

	
	
	<div id="detail_div_instructor" >
		<?php $this->renderPartial('_detail_instructor', array(
			'model' => $model,
			'information' => $information,
			'form' => $form,
		)); ?>
	</div>
	
	<div id="detail_div_student" >
		<?php $this->renderPartial('_detail_student', array(
			'model' => $model,
			'information' => $information,
			'form' => $form,
		)); ?>
	</div>

<!--	<div class="row">
		<?php// echo $form->labelEx($model,'information_id'); ?>
		<?php// echo $form->textField($model,'information_id'); ?>
		<?php //echo $form->error($model,'information_id'); ?>
	</div>-->

	<div class="row">
		<?php echo $form->labelEx($model,'is_inactive'); ?>
		<?php echo $form->dropDownList($model,'is_inactive', array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
		<?php echo $form->error($model,'is_inactive'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->