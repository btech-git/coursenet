<?php
$this->breadcrumbs = array(
	'Program Galleries'=>array('index'),
	$model->id=>array('view', 'id'=>$model->id),
	'Update',
);

$this->menu = array(
	array('label'=>'List ProgramGallery', 'url'=>array('index')),
	array('label'=>'Create ProgramGallery', 'url'=>array('create')),
	array('label'=>'View ProgramGallery', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage ProgramGallery', 'url'=>array('admin')),
);
?>

<h1>Update ProgramGallery <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>