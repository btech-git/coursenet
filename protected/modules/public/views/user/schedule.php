<?php 
	//$allocationClasses as AllocationClass model
	//$shifts as Shift model
?>

<style>
	
	.tableBorder, .tableBorder td, .tableBorder th{
		border: thin solid #000;
		border-collapse: collapse;
	}
</style>
<br/>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/jquery.dropotron.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel-layers.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/init.js'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/demo_accordion.css'); ?>
<?php Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/style_accordion.css'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/modernizr.custom.29473.js'); ?>

<div class="container">
	<section class="ac-container">
		<div class="top-profile">
			<?php $this->renderPartial('_top_profile'); ?>
		</div>

		<h2>Schedule Page</h2>
		<table class="tableBorder">
			<tr>
				<th>Waktu</th>
				<th>Senin</th>
				<th>Selasa</th>
				<th>Rabu</th>
				<th>Kamis</th>
				<th>Jum'at</th>
				<th>Sabtu</th>
				<th>Minggu</th>
			</tr>

			<?php foreach ($shifts as $shift): ?>

			<!--makes 8 <td>s because these attributes (is_monday, is_tuesday, etc.) can't be looped, yet-->
			<tr>
				<td><?php echo CHtml::encode(CHtml::value($shift, 'description')); ?></td>

				<td>
					<?php foreach ($allocationClasses as $allocationClass): ?>
						<?php if (CHtml::value($allocationClass, 'shiftPackage.is_monday') == 1
							&& CHtml::value($allocationClass, 'shiftPackage.shift_id') == $shift->id):	//if shift and day is matched, print material name?>
							<?php echo CHtml::value($allocationClass, 'material.name'); ?>
							<?php break; ?>

						<?php endif; ?>
					<?php endforeach; ?>
				</td>

				<td>
					<?php foreach ($allocationClasses as $allocationClass): ?>
						<?php if (CHtml::value($allocationClass, 'shiftPackage.is_tuesday') == 1
							&& CHtml::value($allocationClass, 'shiftPackage.shift_id') == $shift->id):	//if shift and day is matched, print material name?>
							<?php echo CHtml::value($allocationClass, 'material.name'); ?>
							<?php break; ?>

						<?php endif; ?>
					<?php endforeach; ?>
				</td>

				<td>
					<?php foreach ($allocationClasses as $allocationClass): ?>
						<?php if (CHtml::value($allocationClass, 'shiftPackage.is_wednesday') == 1
							&& CHtml::value($allocationClass, 'shiftPackage.shift_id') == $shift->id):	//if shift and day is matched, print material name?>
							<?php echo CHtml::value($allocationClass, 'material.name'); ?>
							<?php break; ?>

						<?php endif; ?>
					<?php endforeach; ?>
				</td>

				<td>
					<?php foreach ($allocationClasses as $allocationClass): ?>
						<?php if (CHtml::value($allocationClass, 'shiftPackage.is_thursday') == 1
							&& CHtml::value($allocationClass, 'shiftPackage.shift_id') == $shift->id):	//if shift and day is matched, print material name?>
							<?php echo CHtml::value($allocationClass, 'material.name'); ?>
							<?php break; ?>

						<?php endif; ?>
					<?php endforeach; ?>
				</td>

				<td>
					<?php foreach ($allocationClasses as $allocationClass): ?>
						<?php if (CHtml::value($allocationClass, 'shiftPackage.is_friday') == 1
							&& CHtml::value($allocationClass, 'shiftPackage.shift_id') == $shift->id):	//if shift and day is matched, print material name?>
							<?php echo CHtml::value($allocationClass, 'material.name'); ?>
							<?php break; ?>

						<?php endif; ?>
					<?php endforeach; ?>
				</td>

				<td>
					<?php foreach ($allocationClasses as $allocationClass): ?>
						<?php if (CHtml::value($allocationClass, 'shiftPackage.is_saturday') == 1
							&& CHtml::value($allocationClass, 'shiftPackage.shift_id') == $shift->id):	//if shift and day is matched, print material name?>
							<?php echo CHtml::value($allocationClass, 'material.name'); ?>
							<?php break; ?>

						<?php endif; ?>
					<?php endforeach; ?>
				</td>

				<td>
					<?php foreach ($allocationClasses as $allocationClass): ?>
						<?php if (CHtml::value($allocationClass, 'shiftPackage.is_sunday') == 1
							&& CHtml::value($allocationClass, 'shiftPackage.shift_id') == $shift->id):	//if shift and day is matched, print material name?>
							<?php echo CHtml::value($allocationClass, 'material.name'); ?>
							<?php break; ?>

						<?php endif; ?>
					<?php endforeach; ?>
				</td>

			</tr>
			<?php endforeach; ?>
		</table>
	</section>
</div>
