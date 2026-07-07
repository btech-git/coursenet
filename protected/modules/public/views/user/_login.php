<div class="form">

	
	<?php echo CHtml::beginForm(); ?>

		<span>Username</span><br/>
		<?php echo CHtml::activeTextField($model, 'username', array('class' => 'input-text-popup-dialog')); ?>
		<?php echo CHtml::error($model, 'username'); ?>
		<span>Password</span><br/>
		<?php echo CHtml::activePasswordField($model, 'password', array('class' => 'input-text-popup-dialog')); ?>
		<?php echo CHtml::error($model, 'password'); ?>
		<br/>
		<?php echo CHtml::link('Lupa Password', array('/public/default/forgetPassword'),array('class'=>'forget-password')); ?>
		<br/>
		<br/>
		<?php echo CHtml::button('Login', array('name' => 'Search', 'class' => 'btn-popup',
			'onclick' => '
				$.ajax({
					type: "POST",
					url: "' . CController::createUrl('ajaxHtmlLogin') . '",
					data: $(".input-text-popup-dialog").serialize(),
					success: function(data) {
						$("#login-div").html(data);
					}
				});
			',
		)); ?>
		<br/>
		<br/>
		
		<?php if(Yii::app()->session['account'] == 'student'):?>
			<?php echo CHtml::link('Buat Akun', array('/public/default/register', '#',array('class'=>'link-decoration'))); ?>
		<?php endif; ?>
		
		
		<br/>

	<?php echo CHtml::endForm(); ?>
<?php 	Yii::app()->session['login-account'] = Yii::app()->session['account']; ?>
<?php 	Yii::app()->session['account'] = ''; ?>
</div><!-- form -->