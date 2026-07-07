<?php Yii::app()->clientScript->registerScript('about', ''); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/jquery.dropotron.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel-layers.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/init.js'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/demo_accordion.css'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/style_accordion.css'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/modernizr.custom.29473.js'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/simpletabs.css'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/simpletabs_1.3.js'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/fancybox/jquery.fancybox.css'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/jquery.fancybox.js'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/generalCustom.css'); ?>

<!-- Parallax Slider -->

<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/parallaxSlider/demo.css'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/parallaxSlider/style2.css'); ?>

<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/jquery.cslider.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/modernizr.custom.28468.js'); ?>
<script type="text/javascript">
	$(document).ready(function() {
			

		$('.fancybox').fancybox();

			
		$(".fancybox-effects-a").fancybox({
			helpers: {
				title : {
					type : 'outside'
				},
				overlay : {
					speedOut : 0
				}
			}
		});

			


	});
</script>
<script type="text/javascript">
	$(function() {

		$('#da-slider').cslider({
			bgincrement	: 0,
			autoplay	: true
		});

	});
</script>	
<!-- End Register Parallax Slide -->

<br/><br/>
<div class="top-separator">
	<div class="top-separator-breadcumbs">
		<?php echo CHtml::link('Home', array('/public/default/index'), array('class'=>'breadcumbs-home')); ?>
		>
		<span class="breadcumbs-content">About</span>
	</div>
</div>
<div class="container wrap" style="z-index: 1;" >
	<section class="ac-container" >
		<div>
<!--			<input id="ac-1" name="accordion-1" type="checkbox" />
			<label for="ac-1"><h2>VISION & MISSION</h2></label>
			<article class="ac-small">-->
			<div class="container vision" >
				<div class="partner-title"><h2>VISION & MISSION</h2></div>
				<div class="title-line">&nbsp;</div>
				<br/>
				<div class="simpleTabs">
					
					<ul class="simpleTabsNavigation">
						<li><a href="#">Our Vision</a></li>
						<li><a href="#">Our Mission</a></li>
					</ul>
					
					<div class="clear"></div>
					<div class="simpleTabsContent">
						<ul class="simpleTabsContentItem">
							<li>
								<?php $this->beginWidget('CHtmlPurifier'); ?>
								<?php echo CHtml::value($content[0], 'description'); ?>
								<?php $this->endWidget(); ?>

							</li>
						</ul>
					</div>
					<div class="simpleTabsContent">
						<ul class="simpleTabsContentItem">
							<li>
								<?php //$this->beginWidget('CHtmlPurifier'); ?>
								<?php //echo nl2br(CHtml::value($content[1], 'description')); ?>
								<?php echo CHtml::value($content[1], 'description'); ?>
								<?php //$this->endWidget(); ?>

							</li>
						</ul>

					</div>
				</div>
			</div>
			<!--			</article>-->

		</div>
		<br/>
		<div>
<!--			<input id="ac-2" name="accordion-1" type="checkbox" />
			<label for="ac-2"><h2>BOARD OF DIRECTOR</h2></label>
			<article class="ac-medium">-->
			<div class="container bod" style="background-color: whitesmoke; padding: 20px;">
				<div class="container bod inner"padding: 20px;">
				<div class="partner-title"><h2>BOARD OF DIRECTOR</h2></div>
				<div class="title-line">&nbsp;</div>
				<br/>
				<p>
					<?php $this->beginWidget('CHtmlPurifier'); ?>
					<?php echo CHtml::value($content[2], 'description'); ?>
					<?php $this->endWidget(); ?>
				</p>


				<!--			<div id="da-slider" class="da-slider">-->
				<?php $i = 1;
				$count = count($data); ?>
				<?php
				foreach ($data as $model):
					if ($i % 2 == 1)
					{
						?>

						<!--								<div class="da-slide">-->
						<div class="row boxRow">
							<?php
						}
							?>
							<section class="6u 12u(narrower)">
								<div class="box post2 about">
									<div class="da-img" >
										<a href="#" class="image left">
											<img src="<?php echo CHtml::encode($model->file_extension)?>" alt="" class="round-img"/>
											<div class="overlay">
												&nbsp;
											</div>
										</a>
									</div>
								<div class="inner">
										<h3 style="text-align: left;"><?php echo CHtml::encode($model->name)?></h3>
										
										<p style="text-align: left;"><?php echo CHtml::encode($model->position)?></p>
								</div>
								
							</div>
						</section>
						<?php
						if ($i % 2 == 0 || $i === $count)
						{
							?>
						</div>
						<!--							</div>-->
						<?php
					}
					$i++;
				endforeach;
				?>

				<!--				<nav class="da-arrows">
									<span class="da-arrows-prev"></span>
									<span class="da-arrows-next"></span>
								</nav>-->
				<!--			</div>-->


			</div>
			</div>
			<!--			</article>-->
		</div>
		<br/>
		<div>
<!--			<input id="ac-3" name="accordion-1" type="checkbox" />
			<label for="ac-3"><h2>OUR FACILITIES</h2></label>
			<article class="ac-large">-->
			<div class="container facilities">
				<div class="partner-title"><h2>OUR FACILITIES</h2></div>
				<div class="title-line">&nbsp;</div>
				<br/>
				<p>
					<?php $this->beginWidget('CHtmlPurifier'); ?>
					<?php echo nl2br(CHtml::value($content[3], 'description')); ?>
					<?php $this->endWidget(); ?>
				</p>

				<?php $i = 1;
				$count = count($facilities); ?>
				<?php
				foreach ($facilities as $item):
					if ($i % 3 == 1)
					{
						?>


						<div class="row">
							<?php
						}
						?>
						<section class="facilities-box">
							<div class="facilities-box-div">

								<a class="fancybox" href="<?php echo Yii::app()->baseUrl . '/images/facilities/' . $item->file_extension ?>" data-fancybox-group="gallery" >
									<?php echo CHtml::image(Yii::app()->baseUrl . '/images/facilities/' . $item->file_extension, "image", array( "class" => "facilities-box-img" )); ?>
								</a>

							</div>
						</section>			

						<?php
						if ($i % 3 == 0 || $i == $count)
						{
							?>

						</div>
						<?php
					}
					$i++;
				endforeach;
				?>
				<div class="clear">&nbsp;</div>


			</div>
			<!--			</article>-->
		</div>
		
		

		<div>
<!--			<input id="ac-4" name="accordion-1" type="checkbox" />
			<label for="ac-4"><h2>OUR LOCATION</h2></label>
			<article class="ac-large">-->
			<div class="container location" style=" padding: 10px;">
				<div class="partner-title"><h2>OUR LOCATION</h2></div>
				<div class="title-line">&nbsp;</div>
				<br/>
				<p>
					<?php $this->beginWidget('CHtmlPurifier'); ?>
					<?php echo nl2br(CHtml::value($content[4], 'description')); ?>
					<?php $this->endWidget(); ?>
				</p>
				<br/><br/>
				<div class="map">
					<iframe src="https://maps.google.com/maps?f=q&amp;source=s_q&amp;hl=en&amp;geocode=&amp;q=Kuningan,+Jakarta+Capital+Region,+Indonesia&amp;aq=3&amp;oq=kuningan+&amp;sll=37.0625,-95.677068&amp;sspn=37.410045,86.572266&amp;ie=UTF8&amp;hq=&amp;hnear=Kuningan&amp;t=m&amp;z=14&amp;ll=-6.238824,106.830177&amp;output=embed">
					</iframe>
				</div>	
			</div>
			<!--			</article>-->
		</div>
	</section>
</div>

