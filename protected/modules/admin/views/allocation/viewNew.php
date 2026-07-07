<?php
	Yii::app()->clientScript->registerCss('view', '
		table {
			border-collapse: collapse;
		}

		table, th, td {
			border: 1px solid black;
		}

		th {
			text-align: center;
		}

		tr#tableheader th {
			background-color: blue;
			color: white;
		}
	');
	
	$script = '';
	foreach ($allocationClassDates as $allocationClassDate)
	{
		$roomId = $allocationClassDate->allocationClass->room_id;
		$shiftId = $allocationClassDate->allocationClass->schedulePackageShift->shift_id;
		$classDate = $allocationClassDate->class_date;
		$materialName = $allocationClassDate->allocationClass->schedulePackageShift->schedulePackage->material->name;
		$shiftLength = $allocationClassDate->class_shift_length;
		
		$url = CHtml::normalizeUrl(array('update', 'id' => $allocationClassDate->allocation_class_id));
		
		$st = '$("#material_' . $roomId . '_' . $shiftId . '_' . $classDate . '").html("' . $materialName . '");';
		$st .= '$("#material_' . $roomId . '_' . $shiftId . '_' . $classDate . '").attr("rowspan", ' . $shiftLength . ');';
		
		for ($i = $shiftId + 1; $i < $shiftId + $shiftLength; $i++)
		{
			$st .= '$("#material_' . $roomId . '_' . $i . '_' . $classDate . '").attr("style", "display: none");';
		}
		
		$script .= $st;
	}

	Yii::app()->clientScript->registerScript('view', $script);
?>

<?php echo CHtml::beginForm(array(''), 'get'); ?>
	<div>
		<?php echo CHtml::dropDownList('Month', $month, $monthList); ?>
		<?php echo CHtml::dropDownList('Year', $year, $yearList); ?>
		<?php echo CHtml::submitButton('Show'); ?>
		
		<div style="float: right; padding: 5px">
			<span style="font-weight: bold; font-size: larger">
				<?php if ($page > 0): ?>
					<?php echo CHtml::link('<<', array('', 'Month' => $month, 'Year' => $year, 'Page' => $page - 1), array('style' => 'color: lightblue')); ?>
				<?php else: ?>
					<?php echo '<<'; ?>
				<?php endif; ?>
			</span>
			&nbsp;
			<span style="font-weight: bold; font-size: larger">
				<?php if ($page < $lastPage): ?>
					<?php echo CHtml::link('>>', array('', 'Month' => $month, 'Year' => $year, 'Page' => $page + 1), array('style' => 'color: lightblue')); ?>
				<?php else: ?>
					<?php echo '>>'; ?>
				<?php endif; ?>
			</span>
		</div>
		<div style="clear: both"></div>
	</div>
<?php echo CHtml::endForm(); ?>

<br />

<?php $schedulePackageShiftId = isset(Yii::app()->session['SchedulePackageShiftId']) ? Yii::app()->session['SchedulePackageShiftId'] : ''; ?>
<?php $schedulePackageShift = SchedulePackageShift::model()->findByPk($schedulePackageShiftId); ?>
<?php $schedulePackage = SchedulePackage::model()->findByPk($schedulePackageShift->schedule_package_id); ?>
<table>
	<tr id="tableheader">
		<th rowspan="2">Waktu</th>
		<th>Senin</th>
		<th>Selasa</th>
		<th>Rabu</th>
		<th>Kamis</th>
		<th>Jumat</th>
		<th>Sabtu</th>
		<th>Minggu</th>
	</tr>
	<tr>
		<th><?php echo Yii::app()->dateFormatter->format("d MMM", $dates[1]); ?></th>
		<th><?php echo Yii::app()->dateFormatter->format("d MMM", $dates[2]); ?></th>
		<th><?php echo Yii::app()->dateFormatter->format("d MMM", $dates[3]); ?></th>
		<th><?php echo Yii::app()->dateFormatter->format("d MMM", $dates[4]); ?></th>
		<th><?php echo Yii::app()->dateFormatter->format("d MMM", $dates[5]); ?></th>
		<th><?php echo Yii::app()->dateFormatter->format("d MMM", $dates[6]); ?></th>
		<th><?php echo Yii::app()->dateFormatter->format("d MMM", $dates[7]); ?></th>
	</tr>
	<?php foreach ($rooms as $room): ?>
		<tr>
			<td colspan="8" style="background-color: cornsilk; font-weight: bold">
				<?php echo CHtml::encode(CHtml::value($room, 'name')); ?>
			</td>
		</tr>
		<?php $rowCounter=1; ?>
		<?php foreach ($shifts as $shift): ?>
			<?php if ($rowCounter % 2 === 1): ?>
				<tr>
					<td style="text-align: center; background-color: lightgreen">
						<?php echo CHtml::encode(CHtml::value($shift, 'description')); ?>
					</td> 
					<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[1]; ?>" style="text-align: center; background-color: <?php echo ($dates[1] < $firstDateInMonth || $dates[1] > $lastDateInMonth) ? 'gray' : 'white'; ?>">
						<?php echo ($schedulePackageShift->shift_id === $shift->id && $schedulePackage->is_monday) ?  CHtml::link('create', array('create', 'date' => $dates[1], 'roomId' => $room->id, 'shiftId' => $shift->id), array('style' => 'color: blue; text-decoration: none;')) : ''; ?>
					</td>
					<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[2]; ?>" style="text-align: center; background-color: <?php echo ($dates[2] < $firstDateInMonth || $dates[2] > $lastDateInMonth) ? 'gray' : 'white'; ?>">
						<?php echo ($schedulePackageShift->shift_id === $shift->id && $schedulePackage->is_tuesday) ?  CHtml::link('create', array('create', 'date' => $dates[2], 'roomId' => $room->id, 'shiftId' => $shift->id), array('style' => 'color: blue; text-decoration: none;')) :  ''; ?>
					</td>
					<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[3]; ?>" style="text-align: center; background-color: <?php echo ($dates[3] < $firstDateInMonth || $dates[3] > $lastDateInMonth) ? 'gray' : 'white'; ?>">
						<?php echo ($schedulePackageShift->shift_id === $shift->id && $schedulePackage->is_wednesday) ?  CHtml::link('create', array('create', 'date' => $dates[3], 'roomId' => $room->id, 'shiftId' => $shift->id), array('style' => 'color: blue; text-decoration: none;')) :  ''; ?>
					</td>
					<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[4]; ?>" style="text-align: center; background-color: <?php echo ($dates[4] < $firstDateInMonth || $dates[4] > $lastDateInMonth) ? 'gray' : 'white'; ?>">
						<?php echo ($schedulePackageShift->shift_id === $shift->id && $schedulePackage->is_thursday)?  CHtml::link('create', array('create', 'date' => $dates[4], 'roomId' => $room->id, 'shiftId' => $shift->id), array('style' => 'color: blue; text-decoration: none;')) :  ''; ?>
					</td>
					<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[5]; ?>" style="text-align: center; background-color: <?php echo ($dates[5] < $firstDateInMonth || $dates[5] > $lastDateInMonth) ? 'gray' : 'white'; ?>">
						<?php echo ($schedulePackageShift->shift_id === $shift->id && $schedulePackage->is_friday) ?  CHtml::link('create', array('create', 'date' => $dates[5], 'roomId' => $room->id, 'shiftId' => $shift->id), array('style' => 'color: blue; text-decoration: none;')) : ''; ?>
					</td>
					<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[6]; ?>" style="text-align: center; background-color: <?php echo ($dates[6] < $firstDateInMonth || $dates[6] > $lastDateInMonth) ? 'gray' : 'white'; ?>">
						<?php echo ($schedulePackageShift->shift_id === $shift->id  && $schedulePackage->is_saturday) ?  CHtml::link('create', array('create', 'date' => $dates[6], 'roomId' => $room->id, 'shiftId' => $shift->id), array('style' => 'color: blue; text-decoration: none;')) :  ''; ?>
					</td>
					<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[7]; ?>" style="text-align: center; background-color: <?php echo ($dates[7] < $firstDateInMonth || $dates[7] > $lastDateInMonth) ? 'gray' : 'white'; ?>">
						<?php echo ($schedulePackageShift->shift_id === $shift->id && $schedulePackage->is_sunday) ?  CHtml::link('create', array('create', 'date' => $dates[7], 'roomId' => $room->id, 'shiftId' => $shift->id), array('style' => 'color: blue; text-decoration: none;')) :  ''; ?>
					</td>
				</tr>
			<?php else : ?>
				<tr>
					<td style="text-align: center; background-color: lightgreen">
						<?php echo CHtml::encode(CHtml::value($shift, 'description')); ?>
					</td> 
					<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[1]; ?>" style="text-align: center; background-color: <?php echo ($dates[1] < $firstDateInMonth || $dates[1] > $lastDateInMonth) ? 'gray' : 'white'; ?>"></td>
					<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[2]; ?>" style="text-align: center; background-color: <?php echo ($dates[2] < $firstDateInMonth || $dates[2] > $lastDateInMonth) ? 'gray' : 'white'; ?>"></td>
					<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[3]; ?>" style="text-align: center; background-color: <?php echo ($dates[3] < $firstDateInMonth || $dates[3] > $lastDateInMonth) ? 'gray' : 'white'; ?>"></td>
					<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[4]; ?>" style="text-align: center; background-color: <?php echo ($dates[4] < $firstDateInMonth || $dates[4] > $lastDateInMonth) ? 'gray' : 'white'; ?>"></td>
					<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[5]; ?>" style="text-align: center; background-color: <?php echo ($dates[5] < $firstDateInMonth || $dates[5] > $lastDateInMonth) ? 'gray' : 'white'; ?>"></td>
					<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[6]; ?>" style="text-align: center; background-color: <?php echo ($dates[6] < $firstDateInMonth || $dates[6] > $lastDateInMonth) ? 'gray' : 'white'; ?>"></td>
					<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[7]; ?>" style="text-align: center; background-color: <?php echo ($dates[7] < $firstDateInMonth || $dates[7] > $lastDateInMonth) ? 'gray' : 'white'; ?>"></td>
				</tr>
			<?php endif; ?>
			<?php $rowCounter++ ;?>
		<?php endforeach; ?>
	<?php endforeach; ?>
</table>
