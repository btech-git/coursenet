<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/admin_detail.css'); ?>

<?php
/* @var $this JournalController */
/* @var $model Journal */
$this->breadcrumbs=array(
	'Journals'=>array('index'),
	$model->title,
);

$this->menu=array(
	array('label'=>'List Journal', 'url'=>array('index')),
	array('label'=>'Create Journal', 'url'=>array('create')),
	array('label'=>'Update Journal', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete Journal', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Journal', 'url'=>array('admin')),
);
?>

<h1>View Journal #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'journalCategory.name',
		'title',
		'description',
		'updated_time',
		'user.username',
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>


<?php if ($model->file_extension !== null): ?>
	<div style="text-align: center">
		<h2>Uploaded Image</h2>
		<?php echo CHtml::image(Yii::app()->baseUrl.'/images/uploaded/journal/'.$model->file_extension, "image"/*, array("width"=>200)*/, array('width'=>'80%')); ?>  
	</div>
<?php endif; ?>



<br/><br/>
<center><?php echo CHtml::link('Send Email', array('/admin/journal/sendEmail', 'id' => $model->id), array('class'=>'btn-click', 'confirm' => 'Are you sure you want to send this item?')); ?></center>
<br/>
