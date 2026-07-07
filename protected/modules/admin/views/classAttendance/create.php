<h1>Class Attendance</h1>

<?php 
$this->renderPartial('_form', array(
	'model' => $model,
	'allocationClass' => $allocationClass,
	'allocationClassDataProvider' => $allocationClassDataProvider,
	'allocationClassRequest' => $allocationClassRequest,
	'allocationClassRequestDataProvider' => $allocationClassRequestDataProvider
));
?>