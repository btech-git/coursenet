<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/admin_detail.css'); ?>
<?php
$this->breadcrumbs = array(
	'Allocation Requests'=>array('index'),
	'Manage',
);

$this->menu = array(
	array('label'=>'List AllocationRequest', 'url'=>array('index')),
	array('label'=>'Create AllocationRequest', 'url'=>array('create')),
);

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

<h1>Manage Allocation Requests</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
</div>


<center>
	<?php echo CHtml::beginForm(array( '' ), 'get'); ?>
	<div class="row">
		Tanggal Mulai
		<?php
		$this->widget('zii.widgets.jui.CJuiDatePicker', array(
			'name' => 'StartDate',
			'options' => array(
				'dateFormat' => 'yy-mm-dd',
			),
			'htmlOptions' => array(
				'readonly' => true,
			),
		));
		?>

		Sampai
		<?php
		$this->widget('zii.widgets.jui.CJuiDatePicker', array(
			'name' => 'EndDate',
			'options' => array(
				'dateFormat' => 'yy-mm-dd',
			),
			'htmlOptions' => array(
				'readonly' => true,
			),
		));
		?>
	</div>

	<div class="row button">
		<?php echo CHtml::submitButton('Show', array( 'onclick' => '$("#CurrentSort").val(""); return true;', 'name' => 'Submit' )); ?>
		<?php echo CHtml::resetButton('Clear'); ?>
	</div>
	<?php echo CHtml::endForm(); ?>
</center>


<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'allocation-request-grid',
	'dataProvider'=>$dataProvider,
	'filter'=>$model,
	'columns'=>array(
		array(
//            'name' => 'cn_ordinal',
            'header' => 'Request #',
//            'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
//						'<div style="display: inline-block"> &nbsp; /' . AllocationRequest::CN_CONSTANT . '/ &nbsp; </div>' .
//						'<div style="display: inline-block">' . CHtml::textField('CnMonth', $cnMonth, array('maxLength' => 4, 'size' => 2)) . '</div>' .
//						'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
//						'<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
            'value' => '$data->allocationRequest->getCodeNumber(AllocationRequest::CN_CONSTANT)',
            'htmlOptions' => array('style' => 'width: 15%'),
        ),
		array(
			'header' => 'Tanggal',
			'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->allocationRequest->date)'
		),
		array(
			'header' => 'Material',
			'name' => 'material_id',
			'filter' => CHtml::listData(Material::model()->findAll(), 'id', 'name'),
			'value' => 'CHtml::value($data, "allocationRequest.schedulePackageShiftIdMain.schedulePackage.material.name")',
		),
		array(
			'header' => 'Schedule Package Main',
//			'name' => 'schedule_package_id_main',
			'filter' => CHtml::listData(SchedulePackage::model()->findAll(), 'id', 'name'),
			'value' => 'CHtml::value($data, "allocationRequest.schedulePackageShiftIdMain.schedulePackageShiftDetail")',
		),
		array(
			'header' => 'Schedule Package Alternative',
//			'name' => 'schedule_package_id_alternative',
			'filter' => CHtml::listData(SchedulePackage::model()->findAll(), 'id', 'name'),
			'value' => 'CHtml::value($data, "allocationRequest.schedulePackageShiftIdAlternative.schedulePackageShiftDetail")',
		),
		array(
			'header' => 'Promotion',
			'value' => 'CHtml::value($data, "allocationRequest.promotion.name")',
		),
		array(
			'header' => 'Nama Murid',
			'name' => 'information_id',
			'filter' => CHtml::listData(Information::model()->findAll(), 'id', 'full_name'),
			'value' => '$data->user->information->full_name',
		),
		array(
			'header' => 'Email',
			'name' => 'user_id',
			'filter' => CHtml::listData(User::model()->findAll(), 'id', 'email'),
			'value' => '$data->user->email',
		),
		array(
			'header' => 'Status',
			'name' => 'is_paid',
			'filter' => array(ActiveRecord::ACTIVE=>'Unpaid', ActiveRecord::INACTIVE=>'Paid'),
			'type' => 'raw',
			'value' => '($data->is_paid == 0)
					? CHtml::link("Confirm", array("allocationRequest/confirm", "id"=>$data->id), array("class" => "pay-button",  "confirm"=>"Are you sure you want to confirm this item?"))
					: "Approved"',
		),
		array(
			'class'=>'CButtonColumn',
			'template'=>'{view}{update}{delete}',
		),
	),
)); ?>
