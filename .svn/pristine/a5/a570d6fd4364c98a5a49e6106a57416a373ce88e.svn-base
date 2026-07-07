<div class="form">
	<?php echo CHtml::beginForm(); ?>
	<?php //echo CHtml::errorSummary($instructor->user); ?>
	
	<div class="row">
		<?php echo CHtml::label('Code', false); ?>
		<?php echo CHtml::textField('Code'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Nama', FALSE); ?>
		<?php echo CHtml::textField('username'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Alamat', FALSE); ?>
		<?php echo CHtml::textField('address'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('No. Telp.', FALSE); ?>
		<?php echo CHtml::textField('phone'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Email', FALSE); ?>
		<?php echo CHtml::textField('email'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('NPWP', FALSE); ?>
		<?php echo CHtml::textField('npwp'); ?>
	</div>
	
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
			
			<tr>
				<?php for ($i = 0; $i < 7; $i++):?>
				<td style="	border-right: thin solid #000; border-bottom: thin solid #000;">
					<?php echo CHtml::checkBoxList('Shift', 'Select',
						CHtml::listData(Shift::model()->findAll(), 'id', 'description'), 
						array(
							'template' => '{input} {label}',
							'labelOptions' => array('style' => 'display: inline'),
						)); ?>
				</td>
				<?php endfor; ?>
			</tr>
		</table>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Material:', false); ?>
		<?php echo CHtml::checkBoxList('Material', 'selectMaterial',
			CHtml::listData(Material::model()->findAll(), 'id', 'name'),
			array(
				'template' => '{input} {label}',
				'checkAll' => 'Check All',
				'labelOptions' => array('style' => 'display: inline'),
			)); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Komisi', false); ?>
		<?php echo CHtml::textField('Komisi'); ?>
	</div>
	
	<?php echo CHtml::submitButton('Submit', array('name' => 'Submit')); ?>
	
	<?php echo CHtml::endform(); ?>
</div>
