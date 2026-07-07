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
		<span class="breadcumbs-content">Promotion</span>
	</div>
</div>
<div class="container wrap" style="z-index: 1;" >
	<section class="ac-container" >
		<div class="container partner">
			
			<?php foreach ($promotions as $promotion): ?>
				<div class="promotion-row">
					<?php echo CHtml::link(CHtml::image(Yii::app()->baseUrl.'/images/promotion/'.$promotion->file_extension, "image", array("class"=>"promotion-img")), array('/public/default/promotionDetail', 'id'=>$promotion->id ),array('class' => '')); ?>
				</div>

			<?php endforeach; ?>


		</div>
	</section>
</div>
