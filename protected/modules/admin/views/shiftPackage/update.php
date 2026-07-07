<?php
$this->breadcrumbs = array(
	'Shift Packages'=>array('index'),
	$model->id=>array('view', 'id'=>$model->id),
	'Update',
);

$this->menu = array(
	array('label'=>'List ShiftPackage', 'url'=>array('index')),
	array('label'=>'Create ShiftPackage', 'url'=>array('create')),
	array('label'=>'View ShiftPackage', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage ShiftPackage', 'url'=>array('admin')),
);
?>

<h1>Update ShiftPackage <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>