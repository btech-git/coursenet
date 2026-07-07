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
		<span class="breadcumbs-content">Our Training Program</span>
	</div>
</div>
<div class="container bg" style="z-index: 1;" >
<br/>
	<section class="ac-container" >
<!--		<div class="partner-title">OUR TRAINING PROGRAM</div>-->
		
			<div class="container training">
			
			<?php $i = 1; ?>
			<?php foreach ($program as $model): ?>

				<?php if ($i % 2 === 1): ?>
					<div class="row programDiv">
				<?php endif; ?>
					<section class="6u 12u(narrower) trainingProgram">
						<div class="box post trainingBox">
							<?php echo CHtml::image(Yii::app()->baseUrl.'/images/program/'.$model->file_extension, "image", array("width"=>100, "class" => "image left")); ?>
							<div class="inner">
								<h3><?php echo CHtml::encode(CHtml::value($model, 'name')); ?></h3>
								<div class="training-text-separator"></div>
								<div class="program-short-desc">
									<?php $this->beginWidget('CHtmlPurifier'); ?>
										<?php echo nl2br(implode(" ", array_splice((explode(" ", $model->description)), 0, 30)))."...."; ?>
										
									<?php $this->endWidget(); ?>
									
								</div>

								<?php echo CHtml::link('Read more', array('/public/default/programDetail', 'id'=>$model->id ),array('class' => 'btn-read-more-gold')); ?>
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
<br/><br/><br/>
</div>
