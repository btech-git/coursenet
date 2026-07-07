<style>
/*        .container
        {
            position: absolute;
            top: 10%; left: 10%; right: 0; bottom: 0;
        }*/
        .action
        {
            width: 400px;
            height: 30px;
            margin: 10px 0;
        }
        .cropped>img
        {
            margin-right: 10px;
        }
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

<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'board-of-director-form',
	'enableAjaxValidation'=>false,
	'htmlOptions' => array(
		'enctype' => 'multipart/form-data'
	),
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model, 'name'); ?>
		<?php echo $form->textField($model, 'name', array('size'=>50, 'maxlength'=>50)); ?>
		<?php echo $form->error($model, 'name'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'position'); ?>
		<?php echo $form->textField($model, 'position', array('size'=>50, 'maxlength'=>50)); ?>
		<?php echo $form->error($model, 'position'); ?>
	</div>
	
	<div class="row">

		<div>
			<?php if (!$model->isNewRecord): ?>
				<?php echo CHtml::image($model->file_extension, "image"); ?>  
			<?php endif; ?>
		</div>
		<br/>
		<div class="imageBox">
			<div class="thumbBox"></div>
			<div class="spinner" style="display: none">Loading...</div>
		</div>
		<div class="action">
			
			<div class="formLabel"><?php echo CHtml::label('New Image: ', FALSE); ?></div>
			<div class="formInput">
			<?php echo CHtml::fileField('file');	// by this we can upload image?>  
			<?php echo CHtml::activeHiddenField($model, 'file_extension');	// by this we can upload image?> 
			</div>
			<div class="formError"><?php echo CHtml::error($model, 'file'); ?></div>
			
		
			
<!--			<input type="file" id="file" style="float:left; width: 250px">-->
			<input type="button" id="btnCrop" value="Crop" style="float: right">
			<input type="button" id="btnZoomIn" value="+" style="float: right">
			<input type="button" id="btnZoomOut" value="-" style="float: right">
		</div>
		<br/>
		<div class="cropped">

		</div>
	</div>
		
	

<!--	<div class="row">
		<?php //echo $form->labelEx($model, 'image'); ?>
		<?php //echo $form->textField($model, 'image', array('size'=>60, 'maxlength'=>200)); ?>
		<?php //echo $form->error($model, 'image'); ?>
	</div>-->
	<br/><br/>
	<div class="row">
		<?php echo $form->labelEx($model, 'description'); ?>
		<?php $this->widget('cleditor.ECLEditor', array('model' => $model, 'attribute' => "description", 'options' => array('width' => 650, 'height' => 300))); ?>
		<?php echo $form->error($model, 'description'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'is_inactive'); ?>
		<?php echo $form->dropDownList($model,'is_inactive', array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
		<?php echo $form->error($model, 'is_inactive'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->