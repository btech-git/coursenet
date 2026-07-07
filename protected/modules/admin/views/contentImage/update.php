<?php
$this->breadcrumbs = array(
	'Content Images'=>array('index'),
	$model->id=>array('view', 'id'=>$model->id),
	'Update',
);

$this->menu = array(
	array('label'=>'List ContentImage', 'url'=>array('index')),
	array('label'=>'Create ContentImage', 'url'=>array('create')),
	array('label'=>'View ContentImage', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage ContentImage', 'url'=>array('admin')),
);
?>

<h1>Update ContentImage <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>