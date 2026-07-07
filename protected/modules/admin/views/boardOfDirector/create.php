<?php
$this->breadcrumbs = array(
	'Board Of Directors'=>array('index'),
	'Create',
);

$this->menu = array(
	array('label'=>'List BoardOfDirector', 'url'=>array('index')),
	array('label'=>'Manage BoardOfDirector', 'url'=>array('admin')),
);
?>

<h1>Create BoardOfDirector</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>