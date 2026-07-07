<?php
$this->breadcrumbs = array(
	'Program Galleries'=>array('index'),
	'Create',
);

$this->menu = array(
	array('label'=>'List ProgramGallery', 'url'=>array('index')),
	array('label'=>'Manage ProgramGallery', 'url'=>array('admin')),
);
?>

<h1>Create ProgramGallery</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>