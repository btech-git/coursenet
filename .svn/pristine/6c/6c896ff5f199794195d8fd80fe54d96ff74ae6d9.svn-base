
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/jquery.dropotron.min.js'); ?>

<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/jquery.bxslider2.css'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/bxslider/jquery.bxslider.js'); ?>

<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel.min.js'); ?>
<?php //one of these must be deleted for slider to be able to scroll back to beginning (?)
Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel-layers.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/init.js'); ?>

<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/flexslider.css'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/jquery.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/jquery.flexslider.js'); ?>


<!-- Parallax Slider -->

<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/parallaxSlider/demo.css'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/parallaxSlider/style2.css'); ?>

<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/jquery.cslider.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/modernizr.custom.28468.js'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/generalCustom.css'); ?>
<?php //back to beginning slide cannot use bxslider.min.js, must use bxslider.js
//Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/jquery.bxslider.min.js'); ?>
<script type="text/javascript">
	$(function() {

		$('#da-slider').cslider({
			bgincrement	: 0,
			autoplay	: false
		});
		
		$('#da-slider2').cslider({
			bgincrement	: 0,
			autoplay	: false
		});

	});
</script>	
<!-- End Register Parallax Slider -->
<!-- Banner -->
<section id="banner" style="z-index: 1;">
	
	<div id="da-slider2" class="da-slider">
			<?php foreach ($ads as $ad): ?>

				<div class="da-slide banner">
					<center>
						<div class="da-img banner">
							<?php echo CHtml::image(Yii::app()->baseUrl.'/images/content/'.$ad->file_extension, "image", array(
								"width"=>"100%", 
								'height' => '538')); ?>
						</div>
					</center>
				</div>

			<?php endforeach; ?>

		<nav class="da-arrows">
					<span class="da-arrows-prev"></span>
					<span class="da-arrows-next"></span>
		</nav>
		</div>
	
	
</section>

<br/>
<section class="wrapper style1 about" >
	
</section>
<!-- Highlights -->
<section class="wrapper style1 about" >
	<div class="banner-bottom">&nbsp;</div>
	<div class="container background">
		<div class="indexAboutUsWrapper">
			<center><h1 style="font-size: 1.8em;">ABOUT US</h1></center>
			<div class="title-line">&nbsp;</div>
			<br/>
			<div class="row">
				<section class="about-box">
					<div class="box highlight">
						<i class="icon-about-home"><img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/icon/vision.png" alt="" class="icon major"/></i>	
						<h3 class="title-about-home">Vision & Mission</h3>
						<p>
							
							<?php echo CHtml::encode(implode(" ", array_splice((explode(" ", $content[0]->description)), 0, 30)))?>
						</p>
					</div>
				</section>
				<section class="about-box">
					<div class="box highlight">
						<i><img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/icon/board-of-director.png" alt="" class="icon major"/></i>	
						<h3 class="title-about-home">Board of Director</h3>
						<p><?php echo CHtml::encode(implode(" ", array_splice((explode(" ", $content[2]->description)), 0, 30)))?></p>
					</div>
				</section>
				<section class="about-box">
					<div class="box highlight">
						<i><img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/icon/our-facilities.png" alt="" class="icon major"/></i>	
						<h3 class="title-about-home">Our Facilities</h3>
						<p>
							<?php $this->beginWidget('CHtmlPurifier'); ?>
								<?php echo CHtml::encode(implode(" ", array_splice((explode(" ", $content[3]->description)), 0, 30)))?>
							<?php $this->endWidget(); ?>
						</p>
					</div>
				</section>
				<section class="about-box">
					<div class="box highlight">
						<i><img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/icon/our-location.png" alt="" class="icon major"/></i>	
						<h3 class="title-about-home">Our Location</h3>
						<p><?php echo CHtml::encode(implode(" ", array_splice((explode(" ", $content[4]->description)), 0, 30)))?></p>
					</div>
				</section>
			</div>
		</div>
</section>

<!-- Posts -->
<br/>
<section class="wrapper style1">

	<div class="container home">
		<center><h1 style="font-size: 1.8em;">OUR TRAINING PROGRAM</h1></center>
		<div class="title-line">&nbsp;</div>
		<br/>
		<br />
		
		<?php $i = 1; ?>
		<?php foreach ($programs as $program): ?>
		
			<?php if ($i % 2 === 1): ?>
				<div class="row trainingProgramDiv">
			<?php endif; ?>
				<section class="6u 12u(narrower) trainingProgram">
					<div class="box post trainingBox">
						<?php echo CHtml::image(Yii::app()->baseUrl.'/images/program/'.$program->file_extension, "image", array("width"=>100, "class" => "image left")); ?>
						<div class="inner">
							<h3><?php echo CHtml::encode(CHtml::value($program, 'name')); ?></h3>
							<div class="training-text-separator"></div>
							<p><?php echo CHtml::encode(CHtml::value($program, 'note')); ?></p>
							
							<?php echo CHtml::link('Read more', array('/public/default/programDetail', 'id'=>$program->id ),array('class' => 'btn-read-more-gold')); ?>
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

<!-- CTA -->
<section id="cta" class="wrapper style3" style="margin-top: 20px;">
	
	<!--previous version-->
<!--	<div class="container testimonial" style="background-color: gold;">
		<header>
			<h1 style="font-size: 2em;">SATISFIED IT PEOPLE</h1>
			<ul class="bxslider">
				<?php /*foreach ($testimonial as $model): ?>
					<li>
						<center>
							<div class="latest-testimonial">
								<?php echo CHtml::encode($model->description) ?>
								<br/><br/>
							</div>
							<img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/logo/foto-testimonial.png" alt="" class="round-img" />
						</center>
					</li>
				<?php endforeach;*/ ?>

			</ul>
		</header>
	</div>
-->

	<!--<div class="container testimonial"> removing class "container"-->
	<div class="testimonial">
		<br/>
		<h1 style="font-size: 1.8em; color: #000;">SATISFIED IT PEOPLE</h1>
<!--		<br /><br/>-->
<!--		<ul class="bxslider">-->
		<div id="da-slider" class="da-slider">
			<?php foreach ($testimonials as $testimonial): ?>
<!--				<li>-->
				<div class="da-slide">
					<center>
						
						<div class="latest-testimonial">
							<div class="inner-testimonial home">
								<span>
									<?php $this->beginWidget('CHtmlPurifier'); ?>
										<?php echo CHtml::value($testimonial, 'description'); ?>
									<?php $this->endWidget(); ?>
								</span>
							</div>
						</div>
						<div class="da-img">
							<?php echo CHtml::image($testimonial->user->information->file_extension !=null ? $testimonial->user->information->file_extension : 'css/images/icon/basic-testimonial.png', '', 
								array('class' => 'round-img')
							); ?>
						</div>
					</center>
				</div>
<!--				</li>-->
			<?php endforeach; ?>
<!--		</ul>-->
		<nav class="da-arrows">
					<span class="da-arrows-prev"></span>
					<span class="da-arrows-next"></span>
		</nav>
		</div>
	</div>
</section>

<!-- Posts -->
<section class="wrapper style1">
	<center><h1 style="font-size: 1.8em;">COURSE NET JOURNAL</h1></center>
	<div class="title-line">&nbsp;</div>
	<div class="container home journal" >
		

		<?php $i = 1; ?>
		<?php foreach ($journals as $journal): ?>
			<?php if ($i % 2 === 1): ?>
				<div class="row">
			<?php endif; ?>
			<section class="6u 12u(narrower) latestJournal">
				<a style="text-decoration: none; color: black;" href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=public/default/journalDetail&journalID=<?php echo CHtml::encode($journal->id) ?>">
					<div class="box post2 journal">
					<?php echo CHtml::image(Yii::app()->baseUrl.'/images/uploaded/journal/'.$journal->file_extension, "image", array("width"=>100, "class" => "image left")); ?>
						<div class="inner">
							<h3 class="h3-home"><?php echo CHtml::encode($journal->title) ?></h3>
							<div class="separator-journal-home">&nbsp;</div>
							<div class="text-journal-home">
								<?php $this->beginWidget('CHtmlPurifier'); ?>
									<?php echo CHtml::value($journal, 'shortDesc')."...... (baca selengkapnya)"; ?>
								<?php $this->endWidget(); ?>
							</p>
						</div>
					</div>
				</a>
			</section>
					
			<?php if ($i % 2 === 0): ?>
				</div>
			<?php endif; ?>		
		
		<?php $i++; ?>
		<?php endforeach; ?>

	</div>
</section>

<br />
<!-- Highlights -->
<section id="cta" class="wrapper style3" style="margin-top: 20px;">
	<h1 style="color: #000; font-size: 1.8em;">OUR STRATEGIC PARTNER</h1> 
	<div class="title-line">&nbsp;</div>
	<div class="container partner" >
		<header>
			<br/>
			
			<?php foreach ($partners as $partner): ?>
				<i><?php echo CHtml::image(Yii::app()->baseUrl.'/images/partner/'. $partner->file_extension, "image", array("width"=>100, "class" => "icon square")); ?></i>	
			<?php endforeach; ?>
		</header>
	</div>
</section>
