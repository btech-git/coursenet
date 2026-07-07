<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/admin_detail.css'); ?>
<?php

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('allocation-request-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>List Payment Status</h1>


<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'allocation-request-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		array(
			'header' => 'User',
			'name' => 'user_id',
			'value' => '$data->user->information->full_name'
		),
		 array(
			'header' => 'Price',
            'name' => 'unit_price',
            'value' => '$data->unit_price',
        ),
		 array(
			'header'=>'Status',
			 'type'=>'raw',
			 'value'=>'($data->is_paid == 0)
					? CHtml::link("Pay", array("allocationRequest/pay", "id"=>$data->id), array("class" => "pay-button"))
					 : "Paid"',
			 
		),

	),
)); ?>
