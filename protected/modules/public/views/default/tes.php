<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/js/bxslider/jquery.bxslider.css'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/bxslider/jquery.bxslider.js'); ?>

<?php Yii::app()->clientScript->registerScript('index', '
	$(".bxslider").bxSlider(
	{
			//speed: 500,
			pause: 500,
            auto: true,
			controls: false,
			//autoControls: true
			//stopAuto: false,
			//infiniteLoop: true,
	}
	);
	
	
'); ?>

<div class="container testimonial">
	<h1 style="font-size: 2em;">SATISFIED IT PEOPLE</h1>
	<ul class="bxslider">
		<li>
			<center>
			<div class="latest-testimonial">
				<span><?php echo 'Slide 1 aaaaaaaaaaaaaaaaaaaaaaaaaaa'; ?>slide 1</span>
			</div>
			<img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/logo/foto-testimonial.png" alt="" class="round-img" />
			</center>
		</li>

		<li>
		<center>
			<div class="latest-testimonial">
				<?php echo 'Slide 2 bbbbbbbbbbbbbbbbbbbbbbbbbbb'; ?>slide 2
			</div>
			<img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/logo/foto-testimonial.png" alt="" class="round-img" />
		</center>
		</li>

		<li>
		<center>
			<div class="latest-testimonial">
				<?php echo 'Slide 3 ccccccccccccccccccccccccccc'; ?>slide 3
			</div>
			<img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/logo/foto-testimonial.png" alt="" class="round-img" />
		</center>
		</li>

		<li>
		<center>
			<div class="latest-testimonial">
				<?php echo 'Slide 4 dddddddddddddddddddddddddddd'; ?>slide 4
			</div>
			<img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/logo/foto-testimonial.png" alt="" class="round-img" />
		</center>
		</li>
	</ul>
</div>