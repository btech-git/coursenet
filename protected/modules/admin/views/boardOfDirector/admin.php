<?php
$this->breadcrumbs = array(
	'Board Of Directors'=>array('index'),
	'Manage',
);

$this->menu = array(
	array('label'=>'List BoardOfDirector', 'url'=>array('index')),
	array('label'=>'Create BoardOfDirector', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('board-of-director-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Board Of Directors</h1>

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
	'id'=>'board-of-director-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		'name',
		'position',
		array(
			'header' => 'Image',
			'type' => 'raw',
			'value' => 'CHtml::image($data->file_extension, "image", array(
				"height" => "88px", 
				"width" => "88px"
				))',
			'htmlOptions' => array(
				'style' => 'text-align:center;'		//project rims, create employee, warehouse. Finish this slide manager
			)
		),
		'description',
		array(
			'name'=>'is_inactive',
			'filter' => array(ActiveRecord::ACTIVE=>'Active', ActiveRecord::INACTIVE=>'Inactive'),
			'value'=>'$data->status',
		),
		array(
			'class'=>'CButtonColumn',
		),
	),
)); ?>
