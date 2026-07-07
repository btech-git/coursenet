<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/jquery.dropotron.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel-layers.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/init.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/modernizr.custom.29473.js'); ?>
<br/><br/>

<style>
/*        .container
        {
            position: absolute;
            top: 10%; left: 10%; right: 0; bottom: 0;
        }*/
/*        .action
        {
            width: 400px;
            height: 30px;
            margin: 10px 0;
        }*/
/*        .cropped>img
        {
            margin-right: 10px;
        }*/
 </style>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/crop_style.css'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/cropbox.js'); ?>

 <script type="text/javascript">
	
    window.onload = function() {
				
        var options =
        {
            imageBox: '.imageBox',
            thumbBox: '.thumbBox',
            spinner: '.spinner',
            imgSrc: 'avatar.png'
        }
		
        var cropper = new cropbox(options);

        document.querySelector('#file').addEventListener('change', function(){
		   var reader = new FileReader();
            reader.onload = function(e) {
                options.imgSrc = e.target.result;
                cropper = new cropbox(options);
            }
            reader.readAsDataURL(this.files[0]);
            this.files = [];
	
        })
		
        document.querySelector('#btnCrop').addEventListener('click', function(){
			var img = cropper.getDataURL();
			 options.imgSrc = img;
            document.querySelector('.cropped').innerHTML = '<img src="'+img+'">';
			document.getElementById("<?php echo CHtml::activeId($model, 'file_extension'); ?>").value=img;
        })
        document.querySelector('#btnZoomIn').addEventListener('click', function(){
            cropper.zoomIn();
        })
        document.querySelector('#btnZoomOut').addEventListener('click', function(){
            cropper.zoomOut();
			
        })
    };
</script>
<div class="top-separator">
	<div class="top-separator-breadcumbs">
		<?php echo CHtml::link('Home', array('/public/default/index'), array('class'=>'breadcumbs-home')); ?>
		>
		<span class="breadcumbs-content">Profile</span>
	</div>
</div>
<div class="container bg" style="z-index: 1;" >
	<section class="ac-container" >
		<div class="container profile" style="padding: 0px 10px;">
			<br/>
			<div class="top-profile">
				<?php $this->renderPartial('_top_profile'); ?>
			</div>
			<br/>
			
			<div class="profile-center">
<!--				<div class="contact-title-profile">Change Picture</div>
				<div class="title-line">&nbsp;</div>
				<br/>-->
				<div class="form-registration">
					<center>
					<?php $form = $this->beginWidget('CActiveForm', array(
						'id'=>'change-picture-form',
						'enableAjaxValidation'=>false,
						'htmlOptions' => array(
							'enctype' => 'multipart/form-data'
						),
					)); ?>
						

						<?php echo $form->errorSummary($model); ?>

						<div class="row-registration">

							<div>
								<?php if (!$model->isNewRecord): ?>
									<?php echo CHtml::image($model->file_extension, "image"); ?>  
								<?php endif; ?>
							</div>
							<br/>
							<div class="imageBox" style="margin-left: auto; margin-right: auto;">
								<div class="thumbBox"></div>
								<div class="spinner" style="display: none">Loading...</div>
							</div>
							<div class="action">

								<div class="formLabel"><?php echo CHtml::label('New Image: ', FALSE); ?></div>
								<div class="formInput" style="margin-left: auto; margin-right: auto;">
								<?php echo CHtml::fileField('file');	// by this we can upload image?>  
								<?php echo CHtml::activeHiddenField($model, 'file_extension');	// by this we can upload image?> 
								</div>
								<div class="formError"><?php echo CHtml::error($model, 'file'); ?></div>
								<div class="action-btn-profile">
									<input type="button" id="btnCrop" value="Crop" style="float: right">
									<input type="button" id="btnZoomIn" value="+" style="float: right">
									<input type="button" id="btnZoomOut" value="-" style="float: right">
								</div>
							</div>
							
							<div class="cropped"></div>
			
					
							<div class="row-registration button profile" style="text-align: center;">
							<div><?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save', array(
												'class' => 'btn-registration'
											)); ?>
							</div>
							<div><?php echo CHtml::link('Cancel', array('/public/user/profile', 'id'=>Yii::app()->user->id), array(
												'class' => 'btn-registration'
											)); ?>
							</div>
						</div>

					<?php $this->endWidget(); ?>
					</center>
				</div><!-- form -->
				<br/><br/><br/><br/><br/>
			</div>
				
		</div>
			
	</section>

</div>



