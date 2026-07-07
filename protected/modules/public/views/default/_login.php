<div class="form login">
	<div>
		<?php echo CHtml::image(Yii::app()->request->baseUrl. '/css/images/icon/basic-testimonial.png', '', array(
			'style' => 'width: 25%;'
		)); ?>
	</div>
	<?php echo CHtml::beginForm(); ?>
	
		<span class="login-div-label">Username / Email</span><br/>
		<?php echo CHtml::activeTextField($model, 'username', array('class' => 'input-text-popup-dialog')); ?>
		<?php echo CHtml::error($model, 'username'); ?>
		<span class="login-div-label">Password</span><br/>
		<?php echo CHtml::activePasswordField($model, 'password', array('class' => 'input-text-popup-dialog')); ?>
		<?php echo CHtml::error($model, 'password'); ?>
		<div class="popup-separator">&nbsp;</div>
		<?php echo CHtml::link('Lupa Password', array('/public/default/forgetPassword'),array('class'=>'forget-password')); ?>
		<div class="popup-separator">&nbsp;</div>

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
		<div class="popup-separator">&nbsp;</div>
		<?php if ((int)$userCategoryId === 3): ?>
			<?php echo CHtml::link('Buat Akun', array('/public/default/register', '#'),array('class'=>'link-popup')); ?>
		<?php endif; ?>

	<?php echo CHtml::endForm(); ?>

</div><!-- form -->