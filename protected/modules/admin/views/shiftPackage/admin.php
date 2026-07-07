<?php
$this->breadcrumbs = array(
	'Shift Packages'=>array('index'),
	'Manage',
);

$this->menu = array(
	array('label'=>'List ShiftPackage', 'url'=>array('index')),
	array('label'=>'Create ShiftPackage', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('shift-package-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Shift Packages</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php echo CHtml::link('Advanced Search', '#', array('class'=>'search-button')); ?>
<div class="search-form" style="display:none">
<?php $this->renderPartial('_search', array(
	'model'=>$model,
)); ?>
</div><!-- search-form -->

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'shift-package-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		'shiftPackageCategory.name',
		'shift.name',
		'shift.description',
		'shift_length',
		/*
		'is_monday',
		'is_tuesday',
		'is_wednesday',
		'is_thursday',
		'is_friday',
		'is_saturday',
		'is_sunday',
		*/
		array(
			'class'=>'CButtonColumn',
		),
	),
)); ?>
