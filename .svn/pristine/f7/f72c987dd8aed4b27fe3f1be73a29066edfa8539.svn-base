
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/jquery.dropotron.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel-layers.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/init.js'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/demo_accordion.css'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/style_accordion.css'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/modernizr.custom.29473.js'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/fancybox/jquery.fancybox.css'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/jquery.fancybox.js'); ?>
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
			bgincrement	: 0
		});

	});
</script>	
<!-- End Register Parallax Slide -->

<br/><br/>
<div class="top-separator">
	<div class="top-separator-breadcumbs">
		<?php echo CHtml::link('Home', array( '/public/default/index' ), array( 'class' => 'breadcumbs-home' )); ?>
		>
		<span class="breadcumbs-content">Our Training Program</span>
	</div>
</div>
<section id="banner program" style="z-index: 1;">

	<?php foreach ($ads as $ad): ?>
		<?php echo CHtml::image(Yii::app()->baseUrl . '/images/content/' . $ad->id . $ad->file_extension, "image", array( "width" => "100%", 'height' => '365' )); ?>
	<?php endforeach; ?>


</section>
<div class="sub-menu-program">
	<div class="menu-program">
		<div class="menu-program-link"><a href="#program-top" class="cd-top">Deskripsi</a></div>
		<div class="menu-program-link"><a href="#program-middle" class="cd-top">Foto Galeri</a></div>
		<div class="menu-program-link"><a href="#program-bottom" class="cd-top">Kurikulum</a></div>
		<div id="clear">&nbsp;</div>
	</div>

</div>

<div class="program-top">

	<div class="program-desc-wrapper">
		<div class="partner-title">
			<h2>
				<?php echo CHtml::encode($program->name) ?>
			</h2>
		</div>
		<div class="title-line">&nbsp;</div>

		<div class="program-desc-left">
			<br/>
			<?php $this->beginWidget('CHtmlPurifier'); ?>
			<?php echo nl2br(CHtml::value($program, 'description')); ?>
			<?php $this->endWidget(); ?>
		</div>
		<div class="program-desc-right">
			<div class="program-ribbon">
				<div class="program-ribbon-top">
					<?php if (Yii::app()->user->isGuest)
					{ ?>
						<?php echo CHtml::link('DAFTAR', array( '', '#' ), array( 'class' => 'btn-register-program', 'onclick' => '$("#login-dialog").dialog("open"); return false;' )); ?>

						<?php
					}
					else
					{
						?>
						<?php echo CHtml::link('DAFTAR', array( '/public/allocationRequest/create' ), array( 'class' => 'btn-register-program' )); ?>
					<?php } ?>
				</div>
				<div class="program-ribbon-bottom">
					<div class="program-price">
						<?php echo "Rp " . CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $program->price)) . ",-"; ?>
					</div>
					<div class="program-note">
						30 day money back guarantee! Lifetime Access. No Limits! High Quality Training
					</div>
				</div>
			</div>
		</div>
		<div id="clear">&nbsp;</div>
	</div>
</div>
<br/>


<div class="program-middle">
	<div class="partner-title">
		<h2>
			FOTO GALERI
		</h2>
		<div class="title-line detail">&nbsp;</div>
	</div>
	<br/>

	<!--			<div id="da-slider" class="da-slider">-->

	<?php
	$i = 1;
	foreach ($items as $model):
		if ($i % 3 == 1)
		{
			?>

			<!--								<div class="da-slide">-->
			<div class="row">
				<?php
			}
			?>

			<section class="program-box detail">
				<div class="box post program">
					<!--									<div class="da-img">-->
					<a class="fancybox" href="<?php echo Yii::app()->baseUrl . '/images/program/gallery/' . $model->file_extension ?>" data-fancybox-group="gallery" >
						<img src="images/program/gallery/<?php echo CHtml::encode($model->file_extension) ?>" alt="" style="width: 100%;" class="program-box-img"/>

					</a>
					<!--									</div>-->
				</div>
			</section>				



			<?php
			if ($i % 3 == 0 || $i == count($items))
			{
				?>
				<!--							</div>-->
			</div>
			<?php
		}
		$i++;
	endforeach;
	?>

	<!--				<nav class="da-arrows">
				<span class="da-arrows-prev"></span>
				<span class="da-arrows-next"></span>
			</nav>
		</div>-->



</div>

<br/>

<div class="program-bottom">
	<div class="partner-title" style="color: #eee;">
		<h2>
			KURIKULUM
		</h2>
		<div class="title-line detail">&nbsp;</div>
	</div>
	<br/>
	<div class="program-desc curriculum">
		<?php $this->beginWidget('CHtmlPurifier'); ?>
		<?php echo nl2br(CHtml::value($program, 'outline')); ?>
		<?php $this->endWidget(); ?>
	</div>
</div>
