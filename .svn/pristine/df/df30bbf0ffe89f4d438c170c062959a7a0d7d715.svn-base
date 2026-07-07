<?php
$this->breadcrumbs = array(
	'Schedule Packages'=>array('index'),
	'Manage',
);

$this->menu = array(
	array('label'=>'List SchedulePackage', 'url'=>array('index')),
	array('label'=>'Create SchedulePackage', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('schedule-package-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Schedule Packages</h1>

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
	'id'=>'schedule-package-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
//		array(
//            'name' => 'cn_ordinal',
//            'header' => 'Schedule #',
//            'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
//						'<div style="display: inline-block"> &nbsp; /' . SchedulePackage::CN_CONSTANT . '/ &nbsp; </div>' .
//						'<div style="display: inline-block">' . CHtml::textField('CnMonth', $cnMonth, array('maxLength' => 4, 'size' => 2)) . '</div>' .
//						'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
//						'<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
//            'value' => '$data->getCodeNumber(SchedulePackage::CN_CONSTANT)',
//            'htmlOptions' => array('style' => 'width: 15%'),
//        ),
		'code',
		'name',
		array(
			'header' => 'Material',
			//'name' => 'material_id',
			'filter' => CHtml::listData(Material::model()->findAll(), 'id', 'name'),
			'value' => '$data->material->name',
		),
//		array(
//			'header' => 'Shift',
//			//'name' => 'shift_id',
//			'filter' => CHtml::listData(Shift::model()->findAll(), 'id', 'shiftDesc'),
//			'value' => '$data->shift->shiftDesc',
//		),
		array(
			'class'=>'CButtonColumn',
			'template'=>'{view}{update}',
		),
	),
)); ?>
