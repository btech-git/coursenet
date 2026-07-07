<?php
$this->breadcrumbs = array(
	'Material Subjects'=>array('index'),
	$model->id,
);

$this->menu = array(
	array('label'=>'List MaterialSubject', 'url'=>array('index')),
	array('label'=>'Create MaterialSubject', 'url'=>array('create')),
	array('label'=>'Update MaterialSubject', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete MaterialSubject', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage MaterialSubject', 'url'=>array('admin')),
);
?>

<h1>View MaterialSubject #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'subject',
		'class_number',
		'material_id',
		'is_inactive',
	),
)); ?>
