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
		$materialCode = $allocationClassDate->allocationClass->schedulePackageShift->schedulePackage->material->code;
		
		$id = $allocationClassDate->id;
		
		$attendance = ClassAttendanceHeader::model()->findByAttributes
		( 
			array('allocation_class_date_id'=>$allocationClassDate->id),
				array(
					'condition'=>'date=:date',
					'params'=>array('date'=>$classDate),
			
			));
		
		if($attendance)
		{
			$url = CHtml::normalizeUrl(array('update', 'id' => $attendance->id));
		}else
		{
			$url = CHtml::normalizeUrl(array('create', 'classDateId' => $allocationClassDate->id, 'classDate' => $classDate));
		}
		$st = '$("#material_' . $roomId . '_' . $shiftId . '_' . $classDate . '").html("<a href=\'' . $url . '\'>' . $materialCode . '</a>");';
		$st .= '$("#material_' . $roomId . '_' . $shiftId . '_' . $classDate . '").attr("rowspan", ' . $shiftLength . ');';
		$st .= '$("#material_' . $roomId . '_' . $shiftId . '_' . $classDate . '").attr("onclick", "");';
		
		for ($i = $shiftId + 1; $i < $shiftId + $shiftLength; $i++)
		{
			$st .= '$("#material_' . $roomId . '_' . $i . '_' . $classDate . '").attr("style", "display: none");';
			$st .= '$("#material_' . $roomId . '_' . $i . '_' . $classDate . '").attr("onclick", "");';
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
		<th><?php echo $dates[1]; ?></th>
		<th><?php echo $dates[2]; ?></th>
		<th><?php echo $dates[3]; ?></th>
		<th><?php echo $dates[4]; ?></th>
		<th><?php echo $dates[5]; ?></th>
		<th><?php echo $dates[6]; ?></th>
		<th><?php echo $dates[7]; ?></th>
	</tr>
	<?php foreach ($rooms as $room): ?>
		<tr>
			<td colspan="8" style="background-color: cornsilk; font-weight: bold">
				<?php echo CHtml::encode(CHtml::value($room, 'name')); ?>
			</td>
		</tr>
		<?php foreach ($shifts as $shift): ?>
			<tr>
				<td style="text-align: center; background-color: lightgreen">
					<?php echo CHtml::encode(CHtml::value($shift, 'description')); ?>
				</td> 
				<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[1]; ?>" style="text-align: center; background-color: <?php echo ($dates[1] < $firstDateInMonth || $dates[1] > $lastDateInMonth) ? 'gray' : 'white'; ?>" ></td>
				<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[2]; ?>" style="text-align: center; background-color: <?php echo ($dates[2] < $firstDateInMonth || $dates[2] > $lastDateInMonth) ? 'gray' : 'white'; ?>" ></td>
				<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[3]; ?>" style="text-align: center; background-color: <?php echo ($dates[3] < $firstDateInMonth || $dates[3] > $lastDateInMonth) ? 'gray' : 'white'; ?>" ></td>
				<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[4]; ?>" style="text-align: center; background-color: <?php echo ($dates[4] < $firstDateInMonth || $dates[4] > $lastDateInMonth) ? 'gray' : 'white'; ?>" ></td>
				<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[5]; ?>" style="text-align: center; background-color: <?php echo ($dates[5] < $firstDateInMonth || $dates[5] > $lastDateInMonth) ? 'gray' : 'white'; ?>" ></td>
				<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[6]; ?>" style="text-align: center; background-color: <?php echo ($dates[6] < $firstDateInMonth || $dates[6] > $lastDateInMonth) ? 'gray' : 'white'; ?>" ></td>
				<td id="material_<?php echo $room->id; ?>_<?php echo $shift->id; ?>_<?php echo $dates[7]; ?>" style="text-align: center; background-color: <?php echo ($dates[7] < $firstDateInMonth || $dates[7] > $lastDateInMonth) ? 'gray' : 'white'; ?>" ></td>
			</tr>
		<?php endforeach; ?>
	<?php endforeach; ?>
</table>

<div style="display: none">
	<a id="create_link"></a>
</div>