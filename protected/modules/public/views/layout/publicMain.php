<!DOCTYPE HTML>
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="language" content="en" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <meta name="description" content="Accordion with CSS3" />
        <meta name="keywords" content="accordion, css3, sibling selector, radio buttons, input, pseudo class" />
        <meta name="author" content="Codrops" />
		
        <link rel="shortcut icon" href="../favicon.ico">
		
		<!--[if lte IE 8]>
			<link rel="stylesheet" href="css/ie/v8.css" />
		<![endif]-->
		
		<!--[if lte IE 8]>
			<script src="css/ie/html5shiv.js"></script>
		<![endif]-->
		<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/generalCustom.css" />
		
		<noscript>
			<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/skel.css" />
			<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/style.css" />
			<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/style-wide.css" />
			<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/style-mobile.css" />
			<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/style-mobilep.css" />
			<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/style-normal.css" />
			<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/style-narrow.css" />
			<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/style-narrower.css" />
			<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/parallaxSlider/nojs.css" />
			
			
		</noscript>
		
		<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/back-to-top.js'); ?>


		<title>Course Net</title>
	</head>
	
	<body>
		<section class="wrapper style1" >
			<article id="top">
				<div class="container header">
					<div class="header-wrapper" style="z-index: 2; background-color: #fff;">
						<!-- Header -->
						<div id="header" style="z-index: 2;">
							
							<div id="header-left">
								<div class="header-left-img">
									<!-- Logo -->
									<img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/logo/header-logo.png" alt=""/>
								</div>
								<div class="header-left-text">
										<h1>EMPOWERING IT PEOPLE </h1>
								</div>
							</div>
							<div id="header-right">

								<!-- Nav -->
							<nav id="nav">
								<ul>
							<div id="top-header">

								<div id="top-header-right">


									<?php if (!Yii::app()->user->isGuest)
										{
											//echo CHtml::link('<img src="css/images/icon/header-login-button.png" alt=""/>', array('', 'id'=>Yii::app()->user->id ,array('class'=>'link-login')));

											?>

												<?php $user = User::model()->findByPk(Yii::app()->user->id); ?>
												<?php echo CHtml::image($user->information->file_extension!= null ? $user->information->file_extension : 'css/images/icon/header-login-button.png', "image", array('class' => 'profile-picture')); ?>
	<!--											<img src="css/images/icon/header-login-button.png" />-->
												<div class="top-header-bottom">
													<li class="profile"><?php echo CHtml::link('My Profile', array('/public/user/profile', 'id'=>Yii::app()->user->id ),array('class'=>'link-login-profile')); ?></li>
													<li class="profile"><?php echo CHtml::link('Log out', array('/public/default/logout', '#',array('class'=>'link-login-profile'))); ?></li>
												</div>
											<?php


										}
										else
										{
											//echo CHtml::link('<img src="css/images/icon/header-login-button.png" alt=""/>', array('', '#',array('class'=>'link-decoration')));
											//echo CHtml::imageButton('css/images/icon/header-login-button.png', array('name' => 'Search', 'class' => 'btn_blue', 'onclick' => '$("#login-dialog").dialog("open"); return false;'));

											?>
												<img src="css/images/icon/header-login-button.png" onclick="$('#login-dialog').dialog('open')"/>
												<div class="top-header-bottom">
													<li><?php echo CHtml::link('Register / Log in', '#', array('class'=>'link-login','onclick' => '$(\'#login-dialog\').dialog(\'open\'); return false;')); ?></li>
												</div>
											<?php
										}		 
									?>

								</div>	
								<div id="top-header-left">
									<?php if (Yii::app()->session['isLecturer']!='lecturer') : ?>

									<?php if (Yii::app()->user->isGuest)
										{
											//echo CHtml::imageButton('css/images/icon/online-request-button.png', array('name' => 'Search', 'class' => 'btn_blue', 'onclick' => '$("#login-dialog").dialog("open"); return false;'));
											//echo CHtml::link('<img src="css/images/icon/online-request-button.png" alt=""/>', array('', '#',array('class'=>'link-decoration')));
											?>
												<img src="css/images/icon/online-request-button.png" onclick="$('#login-dialog').dialog('open')"/>
												<div class="top-header-bottom">
														<li><?php echo CHtml::link('Online Request','#',array('class'=>'link-login','onclick' => '$(\'#login-dialog\').dialog(\'open\'); return false;')); ?></li>
												</div>
											<?php
										}else{
									?>	
									<?php //echo CHtml::link('<img src="css/images/icon/online-request-button.png" alt=""/>', array('', '#'),array('class'=>'link-decoration')); ?>
										<img src="css/images/icon/online-request-button.png" />
										<div class="top-header-bottom">
											<li><?php echo CHtml::link('Online Request', array('/public/allocationRequest/create'),array('class'=>'link-login')); ?></li>
										</div>

										<?php }?>
									<?php endif; ?>

								</div>
								<div id="clear"></div>

							</div>


								<li><?php echo CHtml::link('Home', array('/public/default/index'), array('class' => (Yii::app()->session['activePage']=='index') ? 'current' : '')); ?></li>
								<li><?php echo CHtml::link('About', array('/public/default/about'), array('class' => (Yii::app()->session['activePage']=='about') ? 'current' : '')); ?></li>	
								<li><?php echo CHtml::link('Our Training Program', array('/public/default/program'), array('class' => (Yii::app()->session['activePage']=='program') ? 'current' : '')); ?></li>
								<li><?php echo CHtml::link('Promotion', array('/public/default/promotion'), array('class' => (Yii::app()->session['activePage']=='promotion') ? 'current' : '')); ?></li>
								<li><?php echo CHtml::link('Our Strategic Partner', array('/public/default/partner'), array('class' => (Yii::app()->session['activePage']=='partner') ? 'current' : '')); ?></li>
								<li><?php echo CHtml::link('Satisfied IT People', array('/public/default/testimonial'), array('class' => (Yii::app()->session['activePage']=='testimonial') ? 'current' : '')); ?></li>
								<li>
									<?php echo CHtml::link('Journal', array('/public/default/journal'), array('class' => (Yii::app()->session['activePage']=='journal') ? 'current' : '')); ?>
									<ul>
										<li><?php echo CHtml::link('Event', array('/public/default/journalCategory', 'categoryID' => 1)); ?></li>
										<li><?php echo CHtml::link('Artikel',array('/public/default/journalCategory', 'categoryID' => 2)); ?></li>
									</ul>
								</li>
								<li><?php echo CHtml::link('Contact', array('/public/default/contact'), array('class' => (Yii::app()->session['activePage']=='contact') ? 'current' : '')); ?></li>
									</ul>
								</nav>
							</div>
							<div id="clear"></div> 
						</div>				
					</div> 
				</div>
			</article>
		</section>
		
	
		<?php echo $content; ?>

		<div id="arrow" style="z-index: 5;">
			<a href="#top" class="cd-top"><img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/icon/go-top-page-button.png" alt=""/></a>
		</div>

		<!-- Footer -->
		<div id="footer">
			<div id="top-footer">
				<?php //$form = $this->beginWidget('CActiveForm', array(
//					'id'=>'subscribe-form',
//					'enableAjaxValidation'=>false,
//					'htmlOptions' => array(
//						'action' => CController::createUrl('subscribe'),
//					),
//				)); ?>
				<?php echo CHtml::beginForm(array('subscribe')); ?>
					<div class="top-footer-left"><img style="height: inherit;" src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/icon/subscribe-newsletter-icon.png" alt=""/></div>
					<div class="top-footer-center">SUBSCRIBE OUR NEWS LETTER</div>
	
					<div class="top-footer-right-first"><?php echo CHtml::textField('SubscribeName', '', array('size'=>60, 'maxlength'=>60, 'placeholder' => 'Your Name', 'class'=> 'footer-input')); ?></div>
					<div class="top-footer-right-second"><?php echo CHtml::textField('SubscribeEmail', '', array('size'=>60, 'maxlength'=>60, 'placeholder' => 'Your Email', 'class'=> 'footer-input')); ?></div>
					<div class="top-footer-button"><?php echo CHtml::submitButton('Go', array('style' => 'width: 100px;
						background-color: #000;
						color:white;
						width : 40px;
						height: 40px;
						padding: 0px;
						margin-left: 2px;
						margin-top: -5px;
						border-radius	: 5px;
						-moz-border-radius	: 5px;
						-webkit-border-radius	: 5px;
						line-height:0em;'
					)); ?></div>
				
					<div class="clear:both;"></div>
				<?php echo CHtml::endForm(); ?>
				<?php //$this->endWidget(); ?>
			</div>
			
			<div class="footer-separator">&nbsp;</div>
			<center class="contact">
				<div class="contact-footer">
					<div class="footer-info-wrapper message">
				
						<div class="footer-contact-img">
							<img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/icon/icon-telp.png" alt=""/>
						</div>
						<div class="footer-contact-text">
							<span>0812.1231.1239</span> &nbsp;
						</div>
						<div class="clear">&nbsp;</div>
					
					</div>
					
					<div class="clear footer">&nbsp;</div>
					
					<div class="footer-info-wrapper email">
						<div class="footer-contact-img message">
							<img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/icon/email-icon.png" alt=""/>
						</div>
						<div class="footer-contact-text">
							<span>info@course-net.com</span> &nbsp;
						</div>
						<div class="clear">&nbsp;</div>
					</div>
					
					<div class="clear footer">&nbsp;</div>
					
					<div class="footer-info-wrapper address">
						<div class="footer-contact-img">
							<img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/icon/icon-alamat-footer.png" alt=""/>
						</div>
						<div class="footer-contact-text">
							<span>Ruko Bolsena Blok A / No. 7 Gading Serpong - Tangerang</span> &nbsp;
						</div>
						<div class="clear">&nbsp;</div>
					</div>
					<div class="clear footer">&nbsp;</div>
				</div>
				<div class="clear footer">&nbsp;</div>
				<br/>
			</center>
		
			<div class="clear">&nbsp;</div>
			<!-- Icons -->
			<ul class="icons">
				<li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/icon/facebook-button.png" alt=""/></a></li>
				<li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/icon/pinterest.png" alt=""/></a></li>
				<li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/icon/twitter.png" alt=""/></a></li>
				<li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/icon/google+.png" alt=""/></a></li>
				<li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/icon/youtube.png" alt=""/></a></li>
				<li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/icon/linkin.png" alt=""/></a></li>
			</ul>

			<!-- Copyright -->
			<div class="copyright">
				Copyright &copy; 2015 Course-net
			</div>
		</div>
		
	
<div>
	<?php
	$this->beginWidget('zii.widgets.jui.CJuiDialog', array(
		'id' => 'login-dialog',
		// additional javascript options for the dialog plugin
		'options' => array(
			'title' => '',
			'autoOpen' => false,
			'width' => 'auto',
			'modal' => true,
			'resizable' => false,
		),
	));
	?>
	
		<div class="popup-dialog">
			<img src="<?php echo Yii::app()->request->baseUrl; ?>/css/images/logo/header-logo.png" alt=""/>
			<br/>
			<br/>
			<?php Yii::app()->session['account'] == ''?>
			<div id="login-div">
				<?php if (Yii::app()->session['account'] == ''): ?>
						<?php $this->renderPartial('_account'); ?>
				<?php else: ?>
						<?php $this->renderPartial('_login', array('model' => new LoginForm())); ?>				
				<?php endif;?>
			</div>
		</div>

					
		<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
	</div>
	</body>
</html>


