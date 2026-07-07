<?php
$this->breadcrumbs = array(
	'Allocation Requests'=>array('index'),
	'Create',
);

$this->menu = array(
	array('label'=>'List AllocationRequest', 'url'=>array('index')),
	array('label'=>'Manage AllocationRequest', 'url'=>array('admin')),
);
?>

<h1>Create AllocationRequest</h1>

<?php echo $this->renderPartial('_form', array(
	'model'=>$model,
	'user' =>$user,
	'userDataProvider' => $userDataProvider,
	)); ?>