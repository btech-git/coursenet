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
			
					<div class="promotion-code">
						<?php echo CHtml::encode(CHtml::value($promotion, 'code')); ?>
					</div>

					<div class="promotion-title">
						<?php echo CHtml::encode(CHtml::value($promotion, 'name')); ?>
					</div>
			
					<div class="promotion-price">
						<?php echo "Rp ".CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $promotion->price)).",-";  ?>
					</div>
			
					<div class="promotion-desc">
						<?php $this->beginWidget('CHtmlPurifier'); ?>
							<?php echo nl2br(CHtml::value($promotion, 'description')); ?>
						<?php $this->endWidget(); ?>
						
					</div>
		</div>
	</section>
</div>
