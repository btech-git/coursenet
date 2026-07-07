<?php
/* @var $this MaterialController */
/* @var $model Material */

$this->breadcrumbs=array(
	'Materials'=>array('index'),
	$materialComponent->material->name=>array('view','id'=>$materialComponent->material->id),
	'Update',
);

$this->menu=array(
	array('label'=>'List Material', 'url'=>array('index')),
	array('label'=>'Create Material', 'url'=>array('create')),
	array('label'=>'View Material', 'url'=>array('view', 'id'=>$materialComponent->material->id)),
	array('label'=>'Manage Material', 'url'=>array('admin')),
);
?>

<h1>Update Material <?php echo $materialComponent->material->id; ?></h1>

<?php $this->renderPartial('_form', array('materialComponent'=>$materialComponent,)); ?>