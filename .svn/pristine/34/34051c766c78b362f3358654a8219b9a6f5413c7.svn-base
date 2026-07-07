<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/admin_detail.css'); ?>
<?php
$this->breadcrumbs = array(
	'Program Galleries'=>array('index'),
	$model->id,
);

$this->menu = array(
	array('label'=>'List ProgramGallery', 'url'=>array('index')),
	array('label'=>'Create ProgramGallery', 'url'=>array('create')),
	array('label'=>'Update ProgramGallery', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete ProgramGallery', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage ProgramGallery', 'url'=>array('admin')),
);
?>

<h1>View Program Gallery #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'program.name',
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
	
)); ?>

<?php if ($model->file_extension !== null): ?>
	<div style="text-align: center">
		<h2>Uploaded Image</h2>
		<?php echo CHtml::image(Yii::app()->baseUrl.'/images/program/gallery/'. $model->file_extension, "image", array("width"=>'50%')); ?>  
	</div>
<?php endif; ?>

<br/>
<center><?php echo CHtml::link('OK', array('/admin/program/view', 'id' => $model->program_id), array('class'=>'btn-click')); ?></center>
<br/>
<br/>
