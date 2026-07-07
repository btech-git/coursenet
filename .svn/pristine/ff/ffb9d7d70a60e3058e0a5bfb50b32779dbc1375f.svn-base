<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/admin_detail.css'); ?>

<?php
$this->breadcrumbs = array(
	'Programs'=>array('index'),
	$model->name,
);

$this->menu = array(
	array('label'=>'List Program', 'url'=>array('index')),
	array('label'=>'Create Program', 'url'=>array('create')),
	array('label'=>'Update Program', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete Program', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Program', 'url'=>array('admin')),
);
?>

<h1>View Program #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'name',
		'note',
		'price',
		'description',
		'curriculum',
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>
<?php if ($model->file_extension !== null): ?>
	<div style="text-align: center">
		<h2>Uploaded Image</h2>
		<?php echo CHtml::image(Yii::app()->baseUrl.'/images/program/'.$model->file_extension, "image", array("width"=>'50%')); ?>  
	</div>
<?php endif; ?>
<br/>
<center><?php echo CHtml::link('Add Photo', array('/admin/programGallery/create', 'id' => $model->id), array('class'=>'btn-click')); ?></center>
<br/>
<br/>
<?php echo $this->renderPartial('_detail_photo', array(
		'items' => $items,
		'model' => $model,
)); ?>