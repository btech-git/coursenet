<?php
$this->breadcrumbs = array(
	'Schedule Packages'=>array('index'),
	$model->name,
);

$this->menu = array(
	array('label'=>'List SchedulePackage', 'url'=>array('index')),
	array('label'=>'Create SchedulePackage', 'url'=>array('create')),
	array('label'=>'Update SchedulePackage', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete SchedulePackage', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage SchedulePackage', 'url'=>array('admin')),
);
?>

<h1>View SchedulePackage #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'code',
//		array(
//			'label' => 'Schedule Package #',
//			'value' => $model->getCodeNumber(SchedulePackage::CN_CONSTANT),
//		),
		'name',
		array(
			'label'=>'Material',
			'value'=>$model->material->name,
		),
//		'shift.shiftDesc',
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
		array(
			'label'=>'Schedule Days',
			'value'=>$model->workingDays,
		),
		array(
			'label'=>'Course Length',
			'value'=>$model->material->course_length,
		),
	),
)); ?>

<br/>

<table style="border-collapse: collapse; border: 1px solid">
	<tr style="border: 1px solid">
		<th>Shift</th>
	</tr>
	<?php foreach ($model->schedulePackageShifts as $i => $shift): ?>
		<tr>
			<td>
				<?php echo CHtml::encode(CHtml::value($shift, 'shift.shiftDesc')); ?>
			</td>
		</tr>
	<?php endforeach; ?>
</table>

<table style="border-collapse: collapse; border: 1px solid">
	<tr style="border: 1px solid">
		<th>Class Number</th>
		<th>Subject</th>
	</tr>
	<?php foreach ($model->schedulePackageSubjects as $i => $subject): ?>
		<tr>
			<td>
				<?php echo CHtml::encode(CHtml::value($subject, 'class_number')); ?>
			</td>
			<td>
				<?php echo CHtml::encode(CHtml::value($subject, 'subject')); ?>
			</td>
		</tr>
	<?php endforeach; ?>
</table>
