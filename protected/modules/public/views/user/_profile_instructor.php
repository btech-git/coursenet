<tr>
	<td style="vertical-align: middle; text-align: left;">Commission</td>
	<td>:</td>
	<td>&nbsp;</td>
	<td class="profile-field"><?php echo CHtml::encode($user->information->commission) ?></td>
</tr>

<tr>
	<td colspan="4" style="vertical-align: top; text-align: left;">
		
		<?php echo CHtml::label('Available Time:', FALSE); ?>

		<table  style="	border-top: thin solid #000; border-left: thin solid #000; width: 140%;">
			<tr>
				<th style="	border-right: thin solid #000; border-bottom: thin solid #000;">Monday</th>
				<th style="	border-right: thin solid #000; border-bottom: thin solid #000;">Tuesday</th>
				<th style="	border-right: thin solid #000; border-bottom: thin solid #000;">Wednesday</th>
				<th style="	border-right: thin solid #000; border-bottom: thin solid #000;">Thursday</th>
				<th style="	border-right: thin solid #000; border-bottom: thin solid #000;">Friday</th>
				<th style="	border-right: thin solid #000; border-bottom: thin solid #000;">Saturday</th>
				<th style="	border-right: thin solid #000; border-bottom: thin solid #000;">Sunday</th>
			</tr>
			<?php foreach ($user->workdaysList as $shiftId => $workdays): ?>
			<tr>
				<?php foreach ($workdays as $day => $workday): ?>
					<?php $shift = Shift::model()->findByPk($shiftId); ?>
					<td style="	border-right: thin solid #000; border-bottom: thin solid #000;">
						<?php echo CHtml::checkBox("WorkdaysList[$shiftId][$day]", $workday, array(
							'style' => 'display: inline',
							'disabled' => true,
							'style' => 'font-size: 8px',
						)); ?>

						<?php echo CHtml::label($shift->description, 'WorkdaysList', array('style' => 'display: inline')); ?>

					</td>
				<?php endforeach; ?>
			</tr>
			<?php endforeach; ?>
		</table>
	</td>
	
</tr>

<tr>
	<td colspan="4" style="text-align: left;">
		<h5>Material :</h5>

<?php $materials = Material::model()->findAll(array(
	'condition' => 'id NOT IN (SELECT material_id FROM tblcn_material WHERE material_id IS NOT NULL)',
	'order' => 'material_id ASC',
)); ?>
<?php $materialsCount = count($materials) ?>
		
	<?php $lastId = ''; ?>
	<?php foreach ($materials as $i => $material): ?>
		<?php if ((int)$lastId !== (int)$material->material_id): ?>
			<?php if ($i > 0): ?>
				</div>
			<?php endif; ?>
				<div class="material-box">
				<span><?php echo $material->material->name; ?></span>
				
		<?php endif; ?>
	
		<div>
			<?php echo CHtml::checkBox("User[materialIds][$material->id]", CHtml::resolveValue($user, "materialIds[$material->id]"), array(
				'value' => $material->id,
				'disabled' => true,
			)); ?>
			<?php echo CHtml::label($material->name, "User_materialIds_{$material->id}", array('style' => 'display: inline')); ?>
		</div>
				
		<?php if ($i === $materialsCount): ?>
			</div>
		<?php endif; ?>
	
		<?php $lastId = $material->material_id; ?>
	<?php endforeach; ?>

		
	</td>
	
</tr>
