<?php
$this->breadcrumbs = array(
	'Shift Packages',
);

$this->menu = array(
	array('label'=>'Create ShiftPackage', 'url'=>array('create')),
	array('label'=>'Manage ShiftPackage', 'url'=>array('admin')),
);
?>

<h1>Shift Packages</h1>

<?php $this->widget('zii.widgets.CListView', array(
	'dataProvider'=>$dataProvider,
	'itemView'=>'_view',
)); ?>
