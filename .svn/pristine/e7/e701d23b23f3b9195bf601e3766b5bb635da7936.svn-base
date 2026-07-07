<?php
$this->breadcrumbs = array(
	'Shift Packages'=>array('index'),
	$model->id,
);

$this->menu = array(
	array('label'=>'List ShiftPackage', 'url'=>array('index')),
	array('label'=>'Create ShiftPackage', 'url'=>array('create')),
	array('label'=>'Update ShiftPackage', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete ShiftPackage', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage ShiftPackage', 'url'=>array('admin')),
);
?>

<h1>View ShiftPackage #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'code',
		'shift_length',
		'shift_id',
		'shift_package_category_id',
		array(
			'label'=>'Working Day',
			'value'=>$model->workingDays,
		),
		
	),
)); ?>
