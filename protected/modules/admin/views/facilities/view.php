<?php
$this->breadcrumbs = array(
	'Facilities'=>array('index'),
	$model->name,
);

$this->menu = array(
	array('label'=>'List Facilities', 'url'=>array('index')),
	array('label'=>'Create Facilities', 'url'=>array('create')),
	array('label'=>'Update Facilities', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete Facilities', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Facilities', 'url'=>array('admin')),
);
?>

<h1>View Facilities #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'name',
		'description',
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>

<?php if ($model->file_extension !== null): ?>
	<div style="text-align: center">
		<h2>Uploaded Image</h2>
		<?php echo CHtml::image(Yii::app()->baseUrl.'/images/facilities/'.$model->file_extension, "image"/*, array("width"=>200)*/); ?>  
	</div>
<?php endif; ?>


