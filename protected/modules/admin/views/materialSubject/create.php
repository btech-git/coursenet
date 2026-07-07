<?php
$this->breadcrumbs = array(
	'Material Subjects'=>array('index'),
	'Create',
);

$this->menu = array(
	array('label'=>'List MaterialSubject', 'url'=>array('index')),
	array('label'=>'Manage MaterialSubject', 'url'=>array('admin')),
);
?>

<h1>Create MaterialSubject</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>