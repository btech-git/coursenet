<style>
	.refreshButton{
		cursor: pointer;
	}
</style>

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
		<span class="breadcumbs-content">Contact</span>
		
	</div>
</div>
<div class="container wrap" style="z-index: 1;" >
	<section class="ac-container" >
		<div class="container testimonial">
			<div class="contact-title short"><h2>CONTACT</h2></div>
			<div class="title-line">&nbsp;</div>
			<br/>
			<?php if(Yii::app()->user->hasFlash('contact')): ?>

			<div class="flash-success">
				<?php echo Yii::app()->user->getFlash('contact'); ?>
			</div>

			<?php else: ?>
			<div class="contact-center">
				<p style="color: red; font-weight: bold;">Hubungi kami melalui kontak form dibawah ini:</p>
				
				<div class="form-registration">
				<?php 
					$script=' $(document).ready(function() {

							document.getElementById("yw0_button").click();
					});';
				  Yii::app()->clientScript->registerScript('yw0_button', $script);

				  ?>

				<?php $form=$this->beginWidget('CActiveForm', array(
					'id'=>'contact-form',
					'enableClientValidation'=>true,
					'clientOptions'=>array(
						'validateOnSubmit'=>true,
					),
				)); ?>
					
					<?php echo $form->errorSummary($model); ?>
					
				<table class="contact-table">
					<tr>
						<td><?php echo $form->labelEx($model,'name'); ?></td>
						<td>&nbsp;</td>
						<td><?php echo $form->textField($model, 'name', array('size'=>8, 'maxlength'=>32, 'class' => 'input_text_registration')); ?></td>
					</tr>
					<tr>
						<td colspan="3"><?php echo $form->error($model, 'name'); ?></td>
					</tr>
					<tr>
						<td><?php echo $form->labelEx($model,'email'); ?></td>
						<td>&nbsp;</td>
						<td><?php echo $form->textField($model, 'email', array('size'=>8, 'maxlength'=>32, 'class' => 'input_text_registration')); ?></td>
					</tr>
					<tr>
						<td colspan="3"><?php echo $form->error($model, 'email'); ?></td>
					</tr>
					<tr>
						<td><?php echo $form->labelEx($model,'subject'); ?></td>
						<td>&nbsp;</td>
						<td><?php echo $form->textField($model, 'subject', array('size'=>8, 'maxlength'=>128, 'class' => 'input_text_registration')); ?></td>
					</tr>
					<tr>
						<td colspan="3"><?php echo $form->error($model, 'subject'); ?></td>
					</tr>
					<tr>
						<td><?php echo $form->labelEx($model,'body'); ?></td>
						<td>&nbsp;</td>
						<td><?php echo $form->textArea($model, 'body', array('rows'=>6, 'cols'=>20)); ?></td>
					</tr>
					<tr>
						<td colspan="3"><?php echo $form->error($model, 'body'); ?></td>
					</tr>
					<?php if(CCaptcha::checkRequirements()): ?>
					<tr>
						<td><?php echo $form->labelEx($model,'verifyCode'); ?></td>
						<td>&nbsp;</td>
						<td><?php echo $form->textField($model,'verifyCode'); ?>
					
						</td>
					</tr>
					<tr>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>
							<?php $this->widget('CCaptcha', array(
								'showRefreshButton' => FALSE,	//hide original (double?) link
								//'buttonLabel' => CHtml::image(Yii::app()->request->baseUrl.'/images/refresh.png')
							)); ?>
							<?php echo CHtml::image(Yii::app()->request->baseUrl.'/images/refresh.png', 'refresh', 
									array(
										'id' => 'yw0_button'
								)); ?>
							<span class="refreshButton">
								
							</span>
						</td>
					</tr>
					<tr>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>Please enter the letters as they are shown in the image above. Letters are not case-sensitive.</td>
					</tr>
					<tr>
						<td colspan="3"><?php echo $form->error($model,'verifyCode'); ?></td>
					</tr>
					<?php endif; ?>
					<tr>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td><?php echo CHtml::submitButton('Kirim', array('class' => 'contactSubmitButton')); ?></td>
					</tr>
				</table>	
				<?php $this->endWidget(); ?>
				
			</div><!-- form -->

			<?php endif; ?>

			</div>
		</div>
	</section>
</div>

<?php 
	//this code if for refreshing captcha image
	$object = new CCaptcha;
	$url=$this->createUrl($object->captchaAction,array(CCaptchaAction::REFRESH_GET_VAR=>true));
	$js = "
		jQuery(document).on('click', '#yw0_button', function(){	//id '#yw0_button' is image's id, to prevent going to another page
		$.ajax({
			url: ".CJSON::encode($url).",
			dataType: 'json',
			cache: false,
			success: function(data) {
				jQuery('#yw0').attr('src', data['url']);	//refershing image. Id '#yw0' is image id
				jQuery('body').data('{$object->captchaAction}.hash', [data['hash1'], data['hash2']]);
			}
		});
		return false;
	});
	";
	Yii::app()->clientScript->registerScript('Yii.CCaptcha#', $js);
?>