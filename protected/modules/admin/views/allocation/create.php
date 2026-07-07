<?php
$this->breadcrumbs = array(
	'Allocation'=>array('admin'),
	'Create',
);

?>

<h1>Create Alokasi Kelas</h1>

<?php echo $this->renderPartial('_form', array(
	'allocation'=>$allocation,
//	'allocationRequest'=>$allocationRequest,
//	'allocationRequestDataProvider' => $allocationRequestDataProvider,
)); ?>