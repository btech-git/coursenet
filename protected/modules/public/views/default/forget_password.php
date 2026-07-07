<?php Yii::app()->clientScript->registerScript('testimonial', ''); ?>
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
		<span class="breadcumbs-content">Forget Password</span>
		
	</div>
</div>
<div class="container wrap" style="z-index: 1;" >
	<section class="ac-container" >
		<div class="container testimonial">
			<div class="partner-title"><h2>FORGET PASSWORD</h2></div>
			<div class="title-line">&nbsp;</div>
			<br/>
			<div class="contact-center">
				<table>
					<tr>
						<td style="vertical-align: middle; text-align: left;">Email :</td>
						<td>&nbsp;</td>
						<td><input type="text"/></td>
					</tr>
					<tr>
						<td colspan="3">&nbsp;</td>
					</tr>
					<tr>
						<td colspan="3" style="text-align: center;"><input type="submit" value="Submit" /></td>
					</tr>
				</table>

			</div>
		</div>
	</section>
</div>
