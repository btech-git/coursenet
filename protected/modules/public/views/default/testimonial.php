<?php Yii::app()->clientScript->registerScript('testimonial', ''); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/jquery.dropotron.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel-layers.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/init.js'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/demo_accordion.css'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/style_accordion.css'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/modernizr.custom.29473.js'); ?>
<br/><br/>
<div class="top-separator">
	<div class="top-separator-breadcumbs">
		<?php echo CHtml::link('Home', array('/public/default/index'), array('class'=>'breadcumbs-home')); ?>
		>
		<span class="breadcumbs-content">Satisfied IT People</span>
	</div>
</div>
<div class="container wrap" style="z-index: 1;" >
	<section class="ac-container" >
		<div class="container testimonial">
			<div class="partner-title"><h2>SATISFIED IT PEOPLE</h2></div>
			<div class="title-line">&nbsp;</div>
			<br/>
			
			<?php $i = 1; ?>
			<?php foreach ($testimonial as $model): ?>
				<?php if($model->user->information->file_extension==null): 
					$img = 'css/images/logo/no-photo.jpg';
					else:
					$img = $model->user->information->file_extension;
				endif;?>
			
				<?php if ($i % 2 === 1): ?>
					<div class="row">
				<?php endif; ?>
						
					<section class="6u 12u(narrower)">
					<div class="box post4">
						<a href="#" class="image center">
							<img src="<?php echo CHtml::encode($img)?>" alt="" />
						</a>
						<br/>
						<h3><?php echo CHtml::encode($model->user->information->full_name) ?></h3>
						<div class="inner-testimonial">
							<p>
								<br />
								<?php $this->beginWidget('CHtmlPurifier'); ?>
									<?php echo nl2br(CHtml::value($model, 'description')); ?>
								<?php $this->endWidget(); ?>
							</p>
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
