<div class="top-profile-icon">
	
	<?php echo CHtml::link(CHtml::image('css/images/icon/profile-icon.png', "",array('class' => (Yii::app()->session['activePage']=='profile') ? 'active-icon' : '')), array('/public/user/profile', 'id'=>Yii::app()->user->id ),array()); ?>
	<br/>
	MY PROFILE
</div>
<div class="top-profile-icon">
	
	<?php echo CHtml::link(CHtml::image('css/images/icon/profile-icon.png', "",array('class' => (Yii::app()->session['activePage']=='schedule') ? 'active-icon' : '')), array('/public/user/schedule', 'id'=>Yii::app()->user->id ),array()); ?>
	<br/>
	MY SCHEDULE
</div>
<div class="top-profile-icon">
	<a href="#"><img src="css/images/icon/profile-icon.png" alt="" /></a>
	<br/>
	REFFERAL COMMISSION
</div>
<div id="clear"></div>
				