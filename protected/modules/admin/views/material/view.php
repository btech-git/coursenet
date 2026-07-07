<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/admin_detail.css'); ?>
	<?php
/* @var $this MaterialController */
/* @var $model Material */

$this->breadcrumbs=array(
	'Materials'=>array('index'),
	$model->name,
);

$this->menu=array(
	array('label'=>'List Material', 'url'=>array('index')),
	array('label'=>'Create Material', 'url'=>array('create')),
	array('label'=>'Update Material', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete Material', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Material', 'url'=>array('admin')),
);
?>

<h1>View Material #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		array(
			'name' => 'Kategori',
			'value' => CHtml::value($model, 'material.name'),
		),
		'code',
		'name',
		array(
			'name' => 'Total Shift',
			'value' => CHtml::value($model, 'course_length'),
		),
		'description',
		'outline',
		'note',
		'price',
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
		<?php echo CHtml::image(Yii::app()->baseUrl.'/images/material/'.$model->file_extension, "image", array("width"=>'50%')); ?>  
	</div>
<?php endif; ?>

<br/>
<center><?php echo CHtml::link('Add Photo', array('/admin/materialGallery/create', 'id' => $model->id), array('class'=>'btn-click')); ?></center>
<br/>
<br/>
<?php echo $this->renderPartial('_detail_photo', array(
		'items' => $items,
		'model' => $model,
)); ?>

