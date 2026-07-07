<?php
/* @var $this MaterialCategoryController */
/* @var $model MaterialCategory */

$this->breadcrumbs=array(
	'Material Categories'=>array('index'),
	$model->name,
);

$this->menu=array(
	array('label'=>'List MaterialCategory', 'url'=>array('index')),
	array('label'=>'Create MaterialCategory', 'url'=>array('create')),
	array('label'=>'Update MaterialCategory', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete MaterialCategory', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage MaterialCategory', 'url'=>array('admin')),
);
?>

<h1>View MaterialCategory #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'name',
		'description',
		'material_category_id',
		'is_inactive',
	),
)); ?>
