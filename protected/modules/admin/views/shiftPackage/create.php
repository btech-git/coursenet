<?php
$this->breadcrumbs = array(
	'Shift Packages'=>array('index'),
	'Create',
);

$this->menu = array(
	array('label'=>'List ShiftPackage', 'url'=>array('index')),
	array('label'=>'Manage ShiftPackage', 'url'=>array('admin')),
);
?>

<h1>Create ShiftPackage</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>