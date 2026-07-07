<?php
$this->breadcrumbs = array(
	'Board Of Directors',
);

$this->menu = array(
	array('label'=>'Create BoardOfDirector', 'url'=>array('create')),
	array('label'=>'Manage BoardOfDirector', 'url'=>array('admin')),
);
?>

<h1>Board Of Directors</h1>

<?php $this->widget('zii.widgets.CListView', array(
	'dataProvider'=>$dataProvider,
	'itemView'=>'_view',
)); ?>
