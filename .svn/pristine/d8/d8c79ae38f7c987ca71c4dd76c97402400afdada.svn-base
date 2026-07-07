<?php
$this->breadcrumbs = array(
	'Board Of Directors'=>array('index'),
	$model->name,
);

$this->menu = array(
	array('label'=>'List BoardOfDirector', 'url'=>array('index')),
	array('label'=>'Create BoardOfDirector', 'url'=>array('create')),
	array('label'=>'Update BoardOfDirector', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete BoardOfDirector', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage BoardOfDirector', 'url'=>array('admin')),
);
?>

<h1>View BoardOfDirector #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'name',
		'position',
		'description',
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>


<?php if ($model->file_extension !== null): ?>
	<div style="text-align: center">
		<h2>Uploaded Image</h2>
		<?php //echo CHtml::image(Yii::app()->baseUrl.'/images/bod/'.$model->id . $model->file_extension, "image"/*, array("width"=>200)*/); ?> 
		<?php echo CHtml::image($model->file_extension, "image"); ?>  
	</div>
<?php endif; ?>
