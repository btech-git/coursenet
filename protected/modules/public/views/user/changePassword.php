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
		<div class="container profile" style="padding: 0px 10px;">
			<br/>
			<div class="top-profile">
				<?php $this->renderPartial('_top_profile'); ?>
			</div>
			<br/>
			<div class="profile-center">
<!--			<div class="contact-title-profile">Change Password</div>
				<div class="title-line">&nbsp;</div>
				<br/>-->
				<div class="form-registration">
				<center>
				<?php $form=$this->beginWidget('CActiveForm', array(
					'id'=>'user-form',
					'enableAjaxValidation'=>false,
				)); ?>

					<p class="note">Fields with <span class="required">*</span> are required.</p>

					<?php echo $form->errorSummary($model); ?>

					<?php if (!$model->isNewRecord): ?>
						<div class="row-registration">
							<?php echo $form->labelEx($model,'current_password'); ?>
							<?php echo $form->passwordField($model,'current_password',array('size'=>32,'maxlength'=>32)); ?>
							<?php echo $form->error($model,'current_password'); ?>
						</div>
					<?php endif; ?>

					<div class="row-registration">
						<?php echo $form->labelEx($model,'new_password'); ?>
						<?php echo $form->passwordField($model,'new_password',array('size'=>32,'maxlength'=>32)); ?>
						<?php echo $form->error($model,'new_password'); ?>
					</div>

					<div class="row-registration">
						<?php echo $form->labelEx($model,'confirm_password'); ?>
						<?php echo $form->passwordField($model,'confirm_password',array('size'=>32,'maxlength'=>32)); ?>
						<?php echo $form->error($model,'confirm_password'); ?>
					</div>

					<br/>
					<br/>
					<div class="row-registration button">
						<div><?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save', array(
											'class' => 'btn-registration'
										)); ?>
						</div>
						<div><?php echo CHtml::link('Cancel', array('/public/user/profile', 'id'=>Yii::app()->user->id), array(
											'class' => 'btn-registration'
										)); ?>
						</div>
						
					

			<?php $this->endWidget(); ?>
			</center>
			</div><!-- form -->
			<br/>
			<br/>
			<br/>
			<br/>
			</div>
		</div>
	</section>
</div>
