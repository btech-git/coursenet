<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->id), array('view', 'id'=>$data->id)); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('code')); ?>:</b>
	<?php echo CHtml::encode($data->code); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('shift_length')); ?>:</b>
	<?php echo CHtml::encode($data->shift_length); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('shift_id')); ?>:</b>
	<?php echo CHtml::encode($data->shift_id); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('shift_package_category_id')); ?>:</b>
	<?php echo CHtml::encode($data->shift_package_category_id); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('is_monday')); ?>:</b>
	<?php echo CHtml::encode($data->is_monday); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('is_tuesday')); ?>:</b>
	<?php echo CHtml::encode($data->is_tuesday); ?>
	<br />

	<?php /*
	<b><?php echo CHtml::encode($data->getAttributeLabel('is_wednesday')); ?>:</b>
	<?php echo CHtml::encode($data->is_wednesday); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('is_thursday')); ?>:</b>
	<?php echo CHtml::encode($data->is_thursday); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('is_friday')); ?>:</b>
	<?php echo CHtml::encode($data->is_friday); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('is_saturday')); ?>:</b>
	<?php echo CHtml::encode($data->is_saturday); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('is_sunday')); ?>:</b>
	<?php echo CHtml::encode($data->is_sunday); ?>
	<br />

	*/ ?>

</div>