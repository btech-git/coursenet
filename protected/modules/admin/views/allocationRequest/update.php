<?php
$this->breadcrumbs = array(
	'Allocation Requests'=>array('index'),
	$model->header->id=>array('view', 'id'=>$model->header->id),
	'Update',
);

$this->menu = array(
	array('label'=>'List AllocationRequest', 'url'=>array('index')),
	array('label'=>'Create AllocationRequest', 'url'=>array('create')),
	array('label'=>'View AllocationRequest', 'url'=>array('view', 'id'=>$model->header->id)),
	array('label'=>'Manage AllocationRequest', 'url'=>array('admin')),
);
?>

<h1>Update AllocationRequest <?php echo $model->header->id; ?></h1>

<?php echo $this->renderPartial('_form', array(
	'model'=>$model,
	'user' =>$user,
	'userDataProvider' => $userDataProvider,
	'materialId' => $materialId,
	)); ?>