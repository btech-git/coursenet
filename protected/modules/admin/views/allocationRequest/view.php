<?php
$this->breadcrumbs = array(
	'Allocation Requests'=>array('index'),
	$model->id,
);

$this->menu = array(
	array('label'=>'List AllocationRequest', 'url'=>array('index')),
	array('label'=>'Create AllocationRequest', 'url'=>array('create')),
	array('label'=>'Update AllocationRequest', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete AllocationRequest', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage AllocationRequest', 'url'=>array('admin')),
);
?>

<h1>View AllocationRequest #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		array(
			'label' => 'Allocation Request #',
			'value' => $model->getCodeNumber(AllocationRequest::CN_CONSTANT),
		),
		array(
			'label'=>'Tanggal',
			'value'=>Yii::app()->dateFormatter->format("d MMMM yyyy", $model->date),
		),
		array(
			'label'=>'Material',
			'value'=>$model->schedulePackageShiftIdMain->schedulePackage->material->name,
		),
		array(
			'label'=>'Jadwal Utama',
			'value'=>$model->schedulePackageShiftIdMain->schedulePackageShiftDetail,
		),
		array(
			'label'=>'Jadwal Alternatif',
			'value'=>$model->schedulePackageShiftIdAlternative->schedulePackageShiftDetail,
		),
		array(
			'label'=>'Cash / Installment',
			'value'=>$model->installmentStatus,
		),
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>


<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'model-detail-grid',
	'dataProvider'=>$detailsDataProvider,
	'columns'=>array(
		'user.email: Email',
		'user.information.full_name: Name',	
		'unit_price'
	),
)); ?>
