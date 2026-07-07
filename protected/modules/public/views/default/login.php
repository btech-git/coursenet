
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/jquery.dropotron.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel-layers.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/init.js'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/demo_accordion.css'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/style_accordion.css'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/modernizr.custom.29473.js'); ?>
<br/><br/><br/><br/><br/><br/>
<div class="container" style="z-index: 1;" >
	<div class="partner-title"><h2>LOGIN</h2></div>
	<br/><br/>

	<div class="login-div">
		<div class="form">

			<?php 	Yii::app()->session['account'] = ''; ?>
			<?php echo CHtml::beginForm(); ?>

				<span>Username</span><br/>
				<?php echo CHtml::activeTextField($model, 'username', array('class' => 'input-text-popup-dialog')); ?>
				<?php echo CHtml::error($model, 'username'); ?>
				<span>Password</span><br/>
				<?php echo CHtml::activePasswordField($model, 'password', array('class' => 'input-text-popup-dialog')); ?>
				<?php echo CHtml::error($model, 'password'); ?>

				<div class="forget-password">
					<?php echo CHtml::link('Lupa Password', array('/public/default/forgetPassword'),array('class'=>'forget-password')); ?>
				</div>
				<br/>
				<br/>
				<?php echo CHtml::button('Login', array('name' => 'Search', 'class' => 'btn-popup',
					'onclick' => '
						$.ajax({
							type: "POST",
							url: "' . CController::createUrl('ajaxHtmlLogin') . '",
							data: $(".input-text-login-div").serialize(),
							success: function(data) {
								$("#login-div").html(data);
							}
						});
					',
				)); ?>
				<br/>
				<br/>
				<?php echo CHtml::link('Buat Akun', array('/public/default/register', '#',array('class'=>'link-decoration'))); ?>
				<br/>

			<?php echo CHtml::endForm(); ?>

		</div><!-- form -->
	</div>

</div>
	
		
