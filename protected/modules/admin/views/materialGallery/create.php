<?php
$this->breadcrumbs = array(
	'Material Galleries'=>array('index'),
	'Create',
);

$this->menu = array(
	array('label'=>'List MaterialGallery', 'url'=>array('index')),
	array('label'=>'Manage MaterialGallery', 'url'=>array('admin')),
);
?>

<h1>Create MaterialGallery</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>