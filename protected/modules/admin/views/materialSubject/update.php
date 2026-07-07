<?php
$this->breadcrumbs = array(
	'Material Subjects'=>array('index'),
	$model->id=>array('view', 'id'=>$model->id),
	'Update',
);

$this->menu = array(
	array('label'=>'List MaterialSubject', 'url'=>array('index')),
	array('label'=>'Create MaterialSubject', 'url'=>array('create')),
	array('label'=>'View MaterialSubject', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage MaterialSubject', 'url'=>array('admin')),
);
?>

<h1>Update MaterialSubject <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>