<div class="row">
	<?php echo CHtml::label('Available Time:', FALSE); ?>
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
					<?php echo CHtml::checkBox("WorkdaysList[$shiftId][$day]", $workday); ?>

					<?php echo CHtml::label($shift->description, "WorkdaysList_{$shiftId}_{$day}", array('style' => 'display: inline')); ?>

				</td>
			<?php endforeach; ?>
		</tr>
		<?php endforeach; ?>
	</table>
</div>

<?php echo CHtml::button("Select All",array('title'=>"Select All",'onclick'=>'check()')); ?>
<?php echo CHtml::button("Unselect All",array('title'=>"Unselect All",'onclick'=>'uncheck()')); ?>

<?php $materials = Material::model()->findAll(array(
	'condition' => 'id NOT IN (SELECT material_id FROM tblcn_material WHERE material_id IS NOT NULL)',
	'order' => 'material_id ASC',
)); ?>
<?php $materialsCount = count($materials) ?>

<div class="row">
	<?php echo CHtml::label('Material:', false); ?>
	
	<br/>
	
	<?php $lastId = ''; ?>
	<?php foreach ($materials as $i => $material): ?>
		<?php if ((int)$lastId !== (int)$material->material_id): ?>
			<?php if ($i > 0): ?>
				</fieldset>
			<?php endif; ?>
				
			<fieldset>
				<legend><?php echo $material->material->name; ?></legend>
				
		<?php endif; ?>
	
		<div>
			<?php echo CHtml::checkBox("User[materialIds][$material->id]", CHtml::resolveValue($model, "materialIds[$material->id]"), array(
				'value' => $material->id,
			)); ?>
			<?php echo CHtml::label($material->name, "User_materialIds_{$material->id}", array('style' => 'display: inline')); ?>
		</div>
	
		<?php if ($i === $materialsCount): ?>
			</fieldset>
		<?php endif; ?>
	
		<?php $lastId = $material->material_id; ?>
	<?php endforeach; ?>
</div>

<div class="row">
	<?php echo $form->labelEx($information,'commission'); ?>
	<?php echo $form->textField($information,'commission',array('size'=>60,'maxlength'=>60)); ?>
	<?php echo $form->error($information,'commission'); ?>
</div>