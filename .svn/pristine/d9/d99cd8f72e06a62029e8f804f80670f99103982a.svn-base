<?php
$this->breadcrumbs = array(
	'Schedule Packages'=>array('index'),
	$model->schedulePackage->name=>array('view', 'id'=>$model->schedulePackage->id),
	'Update',
);

$this->menu = array(
	array('label'=>'List SchedulePackage', 'url'=>array('index')),
	array('label'=>'Create SchedulePackage', 'url'=>array('create')),
	array('label'=>'View SchedulePackage', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage SchedulePackage', 'url'=>array('admin')),
);
?>

<h1>Update SchedulePackage <?php echo $model->schedulePackage->id; ?></h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>