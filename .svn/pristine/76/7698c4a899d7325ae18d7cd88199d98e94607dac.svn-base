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
		<span class="breadcumbs-content">Register</span>
	</div>
</div>
<div class="container wrap" style="z-index: 1;" >
	<section class="ac-container" >
		<div class="container testimonial">
			
			<div class="register-title">REGISTER</div>
			<div class="title-line">&nbsp;</div>
			<br/>
			
<!--			<div class="registerTop">
				<span class="registerIcon">
					<?php //echo CHtml::image('css/images/icon/profile-icon.png', "", array('class' => (Yii::app()->session['activePage']=='profile') ? 'active-icon' : '')); ?>
					<br/>
					MY PROFILE
				</span>
				<span class="registerIcon">
					<?php //echo CHtml::image('css/images/icon/profile-icon.png', ""); ?>
					<br/>
					MY SCHEDULE
				</span>
				<span class="registerIcon">
					<img src="css/images/icon/profile-icon.png" alt="" />
					<br/>
					REFFERAL COMMISSION
				</span>
				<div id="clear"></div>
			</div>-->

<!--			<div class="registerLeft">
				<?php //echo CHtml::image(Yii::app()->request->baseUrl. '/css/images/icon/Originals/profile-icon.png'); ?>
			</div>-->
			
			<div class="registerRight">
				<div class="form-registration">
				<center>
						<?php $form = $this->beginWidget('CActiveForm', array(
							'id'=>'user-form',
							'enableAjaxValidation'=>false,
						)); ?>
					<p style="color: #fff;">Fields with <span class="required">*</span> are required.</p>
							<span class="registration-lable">
								<?php echo $form->errorSummary($model); ?>
								<?php echo $form->errorSummary($information); ?>
							</span>
							<table>
								<tr>
									<td class="registration-lable"><?php echo $form->label($model, 'email'); ?></td>
									<td>&nbsp;</td>
									<td><?php echo $form->textField($model, 'email', array('size'=>32, 'maxlength'=>32, 'class' => 'input_text_registration')); ?></td>
								</tr>
								<tr>
									<td colspan="3" class="registration-lable"><?php echo $form->error($model, 'email'); ?></td>
								</tr>
								<tr>
									<td class="registration-lable"><?php echo $form->labelEx($model,'new_password'); ?></td>
									<td>&nbsp;</td>
									<td><?php echo $form->passwordField($model,'new_password',array('size'=>32,'maxlength'=>32)); ?></td>
								</tr>
								<tr>
									<td colspan="3" class="registration-lable"><?php echo $form->error($model,'new_password'); ?></td>
								</tr>
								<tr>
									<td class="registration-lable"><?php echo $form->labelEx($model,'confirm_password'); ?></td>
									<td>&nbsp;</td>
									<td><?php echo $form->passwordField($model,'confirm_password',array('size'=>32,'maxlength'=>32)); ?></td>
								</tr>
								<tr>
									<td colspan="3" class="registration-lable"><?php echo $form->error($model,'confirm_password'); ?></td>
								</tr>
								
								<tr><!--full name-->
									<td class="registration-lable"><?php echo $form->labelEx($information,'full_name'); ?></td>
									<td>&nbsp;</td>
									<td><?php echo $form->textField($information,'full_name',array('size'=>32,'maxlength'=>32, 'class' => 'input_text_registration')); ?></td>
								</tr>
								<tr>
									<td colspan="3" class="registration-lable"><?php echo $form->error($information,'full_name'); ?></td>
								</tr>
								
								<tr><!--date of birth-->
									<td class="registration-lable"><?php echo $form->labelEx($information,'date_of_birth'); ?></td>
									<td>&nbsp;</td>
									<td>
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
									</td>
								</tr>
								<tr>
									<td colspan="3" class="registration-lable"><?php echo $form->error($information,'date_of_birth'); ?></td>
								</tr>
								
								<tr><!--address-->
									<td class="registration-lable"><?php echo $form->labelEx($information, 'address'); ?></td>
									<td>&nbsp;</td>
									<td>
										<?php echo $form->textArea($information,'address', array('rows'=>6, 'cols'=>50)); ?>
									</td>
								</tr>
								<tr>
									<td colspan="3" class="registration-lable"><?php echo $form->error($information,'full_name'); ?></td>
								</tr>
								
								<tr><!--phone-->
									<td class="registration-lable"><?php echo $form->labelEx($information,'phone'); ?></td>
									<td>&nbsp;</td>
									<td><?php echo $form->textField($information,'phone',array('size'=>32,'maxlength'=>32, 'class' => 'input_text_registration')); ?></td>
								</tr>
								<tr>
									<td colspan="3" class="registration-lable"><?php echo $form->error($information,'phone'); ?></td>
								</tr>
								
								<tr><!--mobile-phone-->
									<td class="registration-lable"><?php echo $form->labelEx($information,'mobile_phone'); ?></td>
									<td>&nbsp;</td>
									<td><?php echo $form->textField($information,'mobile_phone',array('size'=>32,'maxlength'=>32, 'class' => 'input_text_registration')); ?></td>
								</tr>
								<tr>
									<td colspan="3" class="registration-lable"><?php echo $form->error($information,'mobile_phone'); ?></td>
								</tr>
						
								<tr><!--parent_name-->
									<td class="registration-lable"><?php echo $form->labelEx($information, 'parent_name'); ?></td>
									<td>&nbsp;</td>
									<td><?php echo $form->textField($information, 'parent_name',array('size'=>32,'maxlength'=>32, 'class' => 'input_text_registration')); ?></td>
								</tr>
								<tr>
									<td colspan="3" class="registration-lable"><?php echo $form->error($information, 'parent_name'); ?></td>
								</tr>
								
								<tr><!--education-->
									<td class="registration-lable"><?php echo $form->labelEx($information, 'education'); ?></td>
									<td>&nbsp;</td>
									<td><?php echo $form->textField($information, 'education',array('size'=>32,'maxlength'=>32, 'class' => 'input_text_registration')); ?></td>
								</tr>
								<tr>
									<td colspan="3" class="registration-lable"><?php echo $form->error($information, 'education'); ?></td>
								</tr>
								
								<tr><!--major-->
									<td class="registration-lable"><?php echo $form->labelEx($information, 'major'); ?></td>
									<td>&nbsp;</td>
									<td><?php echo $form->textField($information, 'major',array('size'=>32,'maxlength'=>32, 'class' => 'input_text_registration')); ?></td>
								</tr>
								<tr>
									<td colspan="3" class="registration-lable"><?php echo $form->error($information, 'major'); ?></td>
								</tr>
								
								<tr><!--university-->
									<td class="registration-lable"><?php echo $form->labelEx($information, 'university'); ?></td>
									<td>&nbsp;</td>
									<td><?php echo $form->textField($information, 'university',array('size'=>32,'maxlength'=>32, 'class' => 'input_text_registration')); ?></td>
								</tr>
								<tr>
									<td colspan="3" class="registration-lable"><?php echo $form->error($information, 'university'); ?></td>
								</tr>
								
								<tr><!--npwp-->
									<td class="registration-lable"><?php echo $form->labelEx($information, 'npwp'); ?></td>
									<td>&nbsp;</td>
									<td><?php echo $form->textField($information, 'npwp', array('size'=>32,'maxlength'=>32, 'class' => 'input_text_registration')); ?></td>
								</tr>
								<tr>
									<td colspan="3" class="registration-lable"><?php echo $form->error($information, 'npwp'); ?></td>
								</tr>
								
								<tr><!--bank name-->
									<td class="registration-lable"><?php echo $form->labelEx($information, 'bank_name'); ?></td>
									<td>&nbsp;</td>
									<td><?php echo $form->textField($information, 'bank_name',array('size'=>32,'maxlength'=>32, 'class' => 'input_text_registration')); ?></td>
								</tr>
								<tr>
									<td colspan="3" class="registration-lable"><?php echo $form->error($information, 'bank_name'); ?></td>
								</tr>
								
								<tr><!--bank branch-->
									<td class="registration-lable"><?php echo $form->labelEx($information, 'bank_branch'); ?></td>
									<td>&nbsp;</td>
									<td><?php echo $form->textField($information, 'bank_branch',array('size'=>32,'maxlength'=>32, 'class' => 'input_text_registration')); ?></td>
								</tr>
								<tr>
									<td colspan="3" class="registration-lable"><?php echo $form->error($information, 'bank_branch'); ?></td>
								</tr>
								
								<tr><!--bank account number-->
									<td class="registration-lable"><?php echo $form->labelEx($information, 'bank_account_number'); ?></td>
									<td>&nbsp;</td>
									<td><?php echo $form->textField($information, 'bank_account_number',array('size'=>32,'maxlength'=>32, 'class' => 'input_text_registration')); ?></td>
								</tr>
								<tr>
									<td colspan="3" class="registration-lable"><?php echo $form->error($information, 'bank_account_number'); ?></td>
								</tr>
								
								<tr><!--bank account name-->
									<td class="registration-lable"><?php echo $form->labelEx($information, 'bank_account_name'); ?></td>
									<td>&nbsp;</td>
									<td><?php echo $form->textField($information, 'bank_account_name',array('size'=>32,'maxlength'=>32, 'class' => 'input_text_registration')); ?></td>
								</tr>
								<tr>
									<td colspan="3" class="registration-lable"><?php echo $form->error($information, 'bank_account_name'); ?></td>
								</tr>
								<tr>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
							
								<tr>
									<td></td>
									<td></td>
									<td style="text-align: right; ">
										<?php echo CHtml::submitButton('Submit', array(
											'style' => '
												border: 0; 
												background-color: #222; 
												color: #eee;
												font-family: arial;
												height: 40px;
												text-align: right;
											'
										)); ?>
									</td>
								</tr>
							</table>
						<?php $this->endWidget(); ?>
					</center>
				</div><!-- form -->
				<div id="clear"></div>
				<br />
				<br />
			</div>
		</div>
	</section>
</div>
