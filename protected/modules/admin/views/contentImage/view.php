<?php
$this->breadcrumbs = array(
	'Content Images'=>array('index'),
	$model->id,
);

$this->menu = array(
	array('label'=>'List ContentImage', 'url'=>array('index')),
	array('label'=>'Create ContentImage', 'url'=>array('create')),
	array('label'=>'Update ContentImage', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete ContentImage', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage ContentImage', 'url'=>array('admin')),
);
?>

<h1>View ContentImage #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		array(
			'label'=>'Category',
			'value'=>$model->content,
		),
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>

<?php if ($model->file_extension !== null): ?>
	<div style="text-align: center">
		<h2>Uploaded Image</h2>
		<?php echo CHtml::image(Yii::app()->baseUrl.'/images/content/'.$model->file_extension, "image", array("width"=>"100%")); ?>  
	</div>
<?php endif; ?>
