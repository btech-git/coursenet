<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/jquery.dropotron.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel-layers.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/init.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/modernizr.custom.29473.js'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/simpletabs.css'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/simpletabs_1.3.js'); ?>
<br/><br/>
<div class="top-separator">
	<div class="top-separator-breadcumbs">
		<?php echo CHtml::link('Home', array('/public/default/index'), array('class'=>'breadcumbs-home')); ?>
		>
		<span class="breadcumbs-content">Journal</span>
	</div>
</div>
<div class="container wrap" style="z-index: 1;" >
	<section class="ac-container" >
		<div class="container journal" style="padding: 0px 10px;">
			<div class="partner-title short">JOURNAL</div>
			<div class="title-line">&nbsp;</div>
			<br/>
			<div class="journal-left-detail">
				<div class="journal-category">
					<div class="journal-category-left"><span class="category-text"><?php echo CHtml::encode($journal->journalCategory->name) ?></span></div>
					<div class="journal-category-right"></div>
					<div style="clear: both;"></div>
				</div>
				<div class="jornal-detail-title-div">
					<span class="journal-detail-title"><?php echo CHtml::encode($journal->title) ?></span></br/>
					<span class="journal-detail-date"><?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy | HH:mm:ss", $journal->updated_time)) ?></span>
					<br/>
					<br/>
					<center><?php echo CHtml::image(Yii::app()->baseUrl.'/images/uploaded/journal/'.$journal->file_extension, "image", array("class"=>"journal-detail-img")); ?>  </center>
					<span class="image-desc"></span>
					<br/>
					<br/>
					<div class="journal-desc">
						<?php $this->beginWidget('CHtmlPurifier'); ?>
							<?php echo nl2br(CHtml::value($journal, 'description')); ?>
						<?php $this->endWidget(); ?>
					</div>
				
				</div>
				
				<br/>
				<div style="text-align: right">
					<?php echo CHtml::image(Yii::app()->baseUrl.'/css/images/icon/facebook-like-button.png', "image", array("width"=>"10%", "style"=>"height: 30px;")); ?>
					<?php echo CHtml::image(Yii::app()->baseUrl.'/css/images/icon/twitter-button.png', "image", array("width"=>"10%", "style"=>"height: 30px;")); ?>
				</div>
				<div class="line-bottom-journal">&nbsp;</div> 
				<h1 style="text-align: left;">RELATED TOPICS</h1>
				<br/>
				
				<?php $i = 1; $count=  count($relatedJournal);?>
				<?php foreach ($relatedJournal as $item): ?>
					<?php if ($i % 3 === 1): ?>
						<div class="row">
					<?php endif; ?>
						<section class="journal-box">				
							<a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=public/default/journalDetail&journalID=<?php echo CHtml::encode($item->id) ?>"> 
							
								<div class="box post">
									<div class="wrapper-journal-img">
										<!--<img src="css/images/logo/foto-journal.png" alt="" width="100%" />-->
										<?php echo CHtml::image(Yii::app()->baseUrl.'/images/uploaded/journal/'.$item->file_extension, "image", array("class"=>"journal-box-img")); ?>
									</div>
									<p class="journal-title"><?php echo CHtml::encode($item->title) ?></p>

									<div class="btn-read-more">Read more</div>
								</div>
							</a>
						</section>
					<?php if ($i % 3 === 0 ||$i === $count ): ?>
						</div>
					<?php endif; ?>
				
					
			
				<?php $i++; ?>
				<?php endforeach; ?>
				
				<br/>
				
			</div>
		<div class="journal-right">
				<?php foreach ($ads as $ad): ?>
					<center><?php echo CHtml::image(Yii::app()->baseUrl.'/images/content/'. $ad->file_extension, "image", array("width"=>"100%")); ?>  </center>
				<?php endforeach; ?>
				<div class="simpleTabs">
					<ul class="simpleTabsNavigation journal">
						<li><a href="#">Recent Post</a></li>
						<li><a href="#">Popular Post</a></li>
					</ul>
					<div class="simpleTabsContent">
						
						<?php foreach ($latestJournal as $item): ?>
							<section class="journal-box-small">
								<a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=public/default/journalDetail&journalID=<?php echo CHtml::encode($item->id) ?>"> 
									<div class="box post ad-journal">
										<?php echo CHtml::image(Yii::app()->baseUrl.'/images/uploaded/journal/'.$item->file_extension, "image", array("class"=>"image left journal")); ?>
										<div class="right">
											<p style="font-size: 1em;"><?php echo CHtml::encode(implode(" ", array_splice((explode(" ", $item->description)), 0, 10))). "...... (baca selengkapnya)" ?></p>
											<div class="wrapper-date-tab">
												<span class="date-tab-journal"><?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy | HH:mm:ss", $item->updated_time)) ?></span>
											</div>
											
										</div>
									</div>
								</a>
							</section>
						<?php endforeach; ?>

					</div>
					
				</div>
			</div>
			<div id="clear">&nbsp;</div>
			
		
		</div>
	</section>
</div>
