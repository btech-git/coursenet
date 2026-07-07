<?php
$this->breadcrumbs = array(
	'Payment Categories'=>array('index'),
	$model->name,
);

$this->menu = array(
	array('label'=>'List PaymentCategory', 'url'=>array('index')),
	array('label'=>'Create PaymentCategory', 'url'=>array('create')),
	array('label'=>'Update PaymentCategory', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete PaymentCategory', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage PaymentCategory', 'url'=>array('admin')),
);
?>

<h1>View PaymentCategory #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'name',
		'is_inactive',
	),
)); ?>
