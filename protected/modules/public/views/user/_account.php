<div class="form">

	<?php echo CHtml::beginForm(); ?>

	<div class="account-title">Pilih untuk masuk akun :</div>
	<br/>
		
		<?php echo CHtml::button('Student', array('name' => 'Search', 'class' => 'btn-account',
			'onclick' => '
				$.ajax({
					type: "POST",
					url: "' . CController::createUrl('ajaxHtmlAccount', array('accountId' => 'student')) . '",
					data: $(".input-text-popup-dialog").serialize(),
					success: function(data) {
						$("#login-div").html(data);
					}
				});
			',
		)); ?>
		
		
		<?php echo CHtml::button('Lecturer', array('name' => 'Search', 'class' => 'btn-account',
			'onclick' => '
				$.ajax({
					type: "POST",
					url: "' . CController::createUrl('ajaxHtmlAccount', array('accountId' => 'lecturer')) . '",
					data: $(".input-text-popup-dialog").serialize(),
					success: function(data) {
						$("#login-div").html(data);
					}
				});
			',
		)); ?>
		
		

	<?php echo CHtml::endForm(); ?>

</div><!-- form -->