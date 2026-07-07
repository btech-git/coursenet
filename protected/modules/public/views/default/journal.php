
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/jquery.dropotron.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel-layers.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/init.js'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/demo_accordion.css'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/style_accordion.css'); ?>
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
		<div class="container journal">
			<div class="partner-title short"><h2>JOURNAL</h2></div>
			<div class="title-line">&nbsp;</div>
			<br/>
			<div class="journal-left" id="journal-list">
<!--				<div class="journal-category">
					<div class="journal-category-left"><span class="category-text">EVENT</span></div>
					<div class="journal-category-right"></div>
					<div style="clear: both;"></div>
				</div>-->
				
				<?php $i = 1; $count=  count($listJournal);?>
				<?php foreach ($listJournal as $item): ?>
					<?php //if ($i % 3 === 1): ?>
<!--						<div class="row">-->
					<?php //endif; ?>
						<section class="journal-box">				
							<a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=public/default/journalDetail&journalTitle=<?php echo CHtml::encode($item->title) ?>"> 
							
								<div class="box post">
									<div class="wrapper-journal-img">
										<!--<img src="css/images/logo/foto-journal.png" alt="" width="100%" />-->
										<?php echo CHtml::image(Yii::app()->baseUrl.'/images/uploaded/journal/'.$item->file_extension, "image", array("class"=>"journal-box-img")); ?>
									</div>
									<div class="journal-title">
										<?php echo CHtml::encode($item->title); ?>
									</div>
									<div class="btn-read-more">Read more</div>
								</div>
							</a>
						</section>
					<?php// if ($i % 3 === 0 ||$i === $count ): ?>
<!--						</div>-->
					<?php //endif; ?>
				
					
			
				<?php $i++; ?>
				<?php endforeach; ?>
				</div>
				<br/>
				
				<?php 
				$this->widget('ext.yiinfinite-scroll.YiinfiniteScroller', array(
					'contentSelector' => '#journal-list',
					'itemSelector' => 'section.journal-box',
					'loadingText' => 'Loading...',
					'pages' => $page,
				)); 
				?>
<!--				<div class="paging">
					<center>
							<?php
//							$this->widget('CLinkPager', array(
//							'pages'=>$pageEvent,
//							));
							?>
					</center>
				</div>-->

				
<!--				<div class="journal-category">
					<div class="journal-category-left"><span class="category-text">ARTIKEL</span></div>
					<div class="journal-category-right"></div>
					<div style="clear: both;"></div>
				</div>-->
				
			
				
				
		
				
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
	
						<?php foreach ($journal as $item): ?>
							<section class="journal-box-small">
								<a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=public/default/journalDetail&journalID=<?php echo CHtml::encode($item->id) ?>"> 
									<div class="box post">
										<?php echo CHtml::image(Yii::app()->baseUrl.'/images/uploaded/journal/'.$item->file_extension, "image", array("class"=>"image left journal")); ?>
										<div class="right">
											<p style="font-size: 1em;"><?php echo CHtml::encode(implode(" ", array_splice((explode(" ", $item->description)), 0, 10))). "...... (baca selengkapnya" ?></p>
											<div class="wrapper-date-tab">
												<span class="date-tab-journal"><?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy | HH:mm:ss", $item->updated_time)) ?></span>
											</div>
										</div>
									</div>
								</a>
							</section>
						<?php endforeach; ?>
				
					</div>
					<div class="simpleTabsContent"  style="width: 100%;">
	
						<?php foreach ($journal as $item): ?>
							<section class="journal-box-small">
								<a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=public/default/journalDetail&journalID=<?php echo CHtml::encode($item->id) ?>"> 
									<div class="box post">
										<?php echo CHtml::image(Yii::app()->baseUrl.'/images/uploaded/journal/'.$item->file_extension, "image", array("class"=>"image left journal")); ?>
										<div class="right">
											<p style="font-size: 1em;"><?php echo CHtml::encode(implode(" ", array_splice((explode(" ", $item->description)), 0, 10))). "...... (baca selengkapnya" ?></p>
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
			<div id="clear"></div>
			
		
		</div>
	</section>
</div>

<br/>
<br/>
