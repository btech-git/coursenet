<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/jquery.dropotron.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel-layers.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/init.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/modernizr.custom.29473.js'); ?>
<br/><br/>
<div class="top-separator">
	<div class="top-separator-breadcumbs">
		<?php echo CHtml::link('Home', array('/public/default/index'), array('class'=>'breadcumbs-home')); ?>
		>
		<span class="breadcumbs-content">Profile</span>
	</div>
</div>
<div class="container bg" style="z-index: 1;" >
	<section class="ac-container" >
		<div class="container profile" style="padding: 10px 10px;">
			<br/>
			<div class="top-profile">
				<?php $this->renderPartial('_top_profile'); ?>
			</div>
			<br/>
			
<!--			<div class="contact-title-profile">UPDATE PROFILE</div>
			<div class="title-line">&nbsp;</div>
			<br/>-->
			<div class="contact-center profile">
				<div class="form-registration">
					<center>
					<?php $form=$this->beginWidget('CActiveForm', array(
						'id'=>'user-form',
						'enableAjaxValidation'=>false,
					)); ?>

						<p class="note">Fields with <span class="required">*</span> are required.</p>

						<?php echo $form->errorSummary($model); ?>
							<?php echo $form->errorSummary($information); ?>

						<div class="row-registration-profile">
							<?php echo $form->label($model,'email', array('class' => 'profileLabel')); ?>
							<?php echo $form->textField($model,'email',array('size'=>60,'maxlength'=>60, 'class' => 'profileInput')); ?>
							<?php echo $form->error($model,'email'); ?>
						</div>

						<div class="row-registration-profile">
							<?php echo $form->labelEx($information,'full_name', array('class' => 'profileLabel')); ?>
							<?php echo $form->textField($information,'full_name',array('size'=>60,'maxlength'=>60, 'class' => 'profileInput')); ?>
							<?php echo $form->error($information,'full_name'); ?>

						</div>

						<div class="row-registration-profile">
							<?php echo CHtml::label('Tanggal Lahir', false, array('class' => 'profileLabel')); ?>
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
									'class' => 'profileInput'
								),
							));
							?>
							<?php echo CHtml::error($information, 'date_of_birth'); ?>
						</div>

						<div class="row-registration-profile">
							<?php echo $form->labelEx($information,'address', array('class' => 'profileLabel')); ?>
							<?php echo $form->textArea($information,'address', array('rows'=>6, 'cols'=>50, 'class' => 'profileInput')); ?>
							<?php echo $form->error($information,'address'); ?>
						</div>

						<div class="row-registration-profile">
							<?php echo $form->labelEx($information,'phone', array('class' => 'profileLabel')); ?>
							<?php echo $form->textField($information,'phone',array('size'=>60,'maxlength'=>60, 'class' => 'profileInput')); ?>
							<?php echo $form->error($information,'phone'); ?>
						</div>

						<div class="row-registration-profile">
							<?php echo $form->labelEx($information,'mobile_phone', array('class' => 'profileLabel')); ?>
							<?php echo $form->textField($information,'mobile_phone',array('size'=>60,'maxlength'=>60, 'class' => 'profileInput')); ?>
							<?php echo $form->error($information,'mobile_phone'); ?>
						</div>
						
						
						
						<?php if($model->user_category_id==3): ?>
							<?php $this->renderPartial('_detail_student', array(
								'model' => $model,
								'information' => $information,
								'form' => $form,
							)); ?>
						<?php else: ?>
							<?php $this->renderPartial('_detail_instructor', array(
								'model' => $model,
								'information' => $information,
								'form' => $form,
							)); ?>
						<?php endif; ?>
						
						
						
						<br/>
						<div class="row-registration button">
						
								<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save', array(
											'class' => 'btn-registration update'
										)); ?>
								
						
						</div>
						
					<?php $this->endWidget(); ?>
					</center>
					</div><!-- form -->
					<br/>
					<br/>
					<br/>
					<br/>
					<br/>
			</div>
		</div>
	</section>
</div>






