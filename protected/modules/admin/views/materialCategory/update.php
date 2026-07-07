<?php
/* @var $this MaterialCategoryController */
/* @var $model MaterialCategory */

$this->breadcrumbs=array(
	'Material Categories'=>array('index'),
	$model->name=>array('view','id'=>$model->id),
	'Update',
);

$this->menu=array(
	array('label'=>'List MaterialCategory', 'url'=>array('index')),
	array('label'=>'Create MaterialCategory', 'url'=>array('create')),
	array('label'=>'View MaterialCategory', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage MaterialCategory', 'url'=>array('admin')),
);
?>

<h1>Update MaterialCategory <?php echo $model->id; ?></h1>

<?php $this->renderPartial('_form', array('model'=>$model)); ?>