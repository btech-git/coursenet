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
		<span class="breadcumbs-content">Our Strategic Partner</span>
	</div>
</div>
<div class="container wrap" style="z-index: 1;" >
	<section class="ac-container" >
		<div class="container partner">
			<div class="partner-title"><h2>OUR STRATEGIC PARTNER</h2></div>
			<div class="title-line">&nbsp;</div>
			<br/>
			
			<?php $i = 1; ?>
			<?php foreach ($data as $model): ?>
			
				<?php if ($i % 2 === 1): ?>
					<div class="row">
				<?php endif; ?>
						
					<section class="6u 12u(narrower)">
						<div class="box post partner">
							<?php echo CHtml::image(Yii::app()->baseUrl.'/images/partner/'.$model->file_extension, "image", array("width"=>100, "class" => "image left")); ?>  
							<div class="inner">
								<h3 class="h3-home"><?php echo CHtml::encode($model->name) ?></h3>
								<br />
								<div class="partner-desc">
									<?php $this->beginWidget('CHtmlPurifier'); ?>
										<?php echo nl2br(CHtml::value($model, 'description')); ?>
									<?php $this->endWidget(); ?>
								</div>
							</div>
						</div>
					</section>
						
				<?php if ($i % 2 === 0): ?>
					</div>
				<?php endif; ?>
			
				<?php $i++; ?>
			<?php endforeach; ?>



		</div>
	</section>
</div>
