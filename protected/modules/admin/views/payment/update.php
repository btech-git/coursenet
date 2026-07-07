<h1>Update Payment</h1>

<?php 
$this->renderPartial('_form', array(
	'model' => $model,
	'allocationRequestDetail' => $allocationRequestDetail,
	'allocationRequestDetailDataProvider' => $allocationRequestDetailDataProvider
));
?>