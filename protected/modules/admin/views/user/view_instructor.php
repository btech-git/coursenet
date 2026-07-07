<?php
/* @var $this UserController */
/* @var $model User */

$this->breadcrumbs=array(
	'Users'=>array('index'),
	$model->id,
);

$this->menu=array(
	array('label'=>'List User', 'url'=>array('index')),
	array('label'=>'Create User', 'url'=>array('create')),
	array('label'=>'Update User', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete User', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage User', 'url'=>array('admin')),
);
?>

<h1>View User #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'email',
		'activation_code',
		array(
			'label'=>'Category',
			'value'=>$model->userCategory->name,
		),
		array(
			'label'=>'Full Name',
			'value'=>$model->information->full_name,
		),
		array(
			'label'=>'Date of Birth',
			'value'=>Yii::app()->dateFormatter->format("d MMMM yyyy", $model->information->date_of_birth),
		),
		array(
			'label'=>'Address',
			'value'=>$model->information->address,
		),
		array(
			'label'=>'Phone',
			'value'=>$model->information->phone,
		),
		array(
			'label'=>'Mobile Phone',
			'value'=>$model->information->mobile_phone,
		),
		array(
			'label'=>'Commission',
			'value'=>$model->information->commission,
		),
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
		
	),
)); ?>

<br/>


<div class="row">
	<h5>Available Time :</h5>

	<table  style="	border-top: thin solid #000; border-left: thin solid #000;">
		<tr>
			<th style="	border-right: thin solid #000; border-bottom: thin solid #000;">Monday</th>
			<th style="	border-right: thin solid #000; border-bottom: thin solid #000;">Tuesday</th>
			<th style="	border-right: thin solid #000; border-bottom: thin solid #000;">Wednesday</th>
			<th style="	border-right: thin solid #000; border-bottom: thin solid #000;">Thursday</th>
			<th style="	border-right: thin solid #000; border-bottom: thin solid #000;">Friday</th>
			<th style="	border-right: thin solid #000; border-bottom: thin solid #000;">Saturday</th>
			<th style="	border-right: thin solid #000; border-bottom: thin solid #000;">Sunday</th>
		</tr>
		<?php foreach ($model->workdaysList as $shiftId => $workdays): ?>
		<tr>
			<?php foreach ($workdays as $day => $workday): ?>
				<?php $shift = Shift::model()->findByPk($shiftId); ?>
				<td style="	border-right: thin solid #000; border-bottom: thin solid #000;">
					<?php echo CHtml::checkBox("WorkdaysList[$shiftId][$day]", $workday, array(
						'style' => 'display: inline',
						'disabled' => true,
					)); ?>

					<?php echo CHtml::label($shift->description, 'WorkdaysList', array('style' => 'display: inline')); ?>

				</td>
			<?php endforeach; ?>
		</tr>
		<?php endforeach; ?>
	</table>
</div>


<h5>Material :</h5>

<?php $materials = Material::model()->findAll(array(
	'condition' => 'id NOT IN (SELECT material_id FROM tblcn_material WHERE material_id IS NOT NULL)',
	'order' => 'material_id ASC',
)); ?>
<?php $materialsCount = count($materials) ?>

<div class="row">

	<?php $lastId = ''; ?>
	<?php foreach ($materials as $i => $material): ?>
		<?php if ((int)$lastId !== (int)$material->material_id): ?>
			<?php if ($i > 0): ?>
<!--				</div>-->
			<?php endif; ?>
				
<!--			<div class="material-box">-->
				<span><?php echo $material->material->name; ?></span>
				
		<?php endif; ?>
	
		<div>
			<?php echo CHtml::checkBox("User[materialIds][$material->id]", CHtml::resolveValue($model, "materialIds[$material->id]"), array(
				'value' => $material->id,
				'disabled' => true,
			)); ?>
			<?php echo CHtml::label($material->name, "User_materialIds_{$material->id}", array('style' => 'display: inline')); ?>
		</div>
	
		<?php if ($i === $materialsCount): ?>
<!--			</div>-->
		<?php endif; ?>
	
		<?php $lastId = $material->material_id; ?>
	<?php endforeach; ?>
</div>

