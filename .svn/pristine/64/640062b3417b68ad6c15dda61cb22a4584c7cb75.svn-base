<table>
	<tr>
		<th>Subject</th>
	</tr>
	
	<?php foreach ($materialComponent->subjects as $i => $subject): ?>
		<?php $subject->class_number = $i+1;?>
		<tr>
			<td>
				<?php echo CHtml::activeHiddenField($subject, "[$i]class_number", array('value' => $i+1)); ?>
				<?php echo CHtml::encode(CHtml::value($subject, 'class_number')); ?>
			</td>
			<td>
				<?php echo CHtml::activeTextField($subject, "[$i]subject", array('size' => 50, 'maxlength' => 60)); ?>
			</td>
			<td>
				<?php if ($subject->isNewRecord): ?>
					<?php echo CHtml::button('Delete', array(
						'onclick'=>CHtml::ajax(array(
							'type'=>'POST',
							'url'=>CController::createUrl('ajaxHtmlRemoveDetail', array('id'=>$materialComponent->material->id, 'index'=>$i)),
							'update'=>'#detail_div',
						)),
					)); ?>
				<?php else: ?>
					<?php echo CHtml::activeDropDownList($subject, "[$i]is_inactive", array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
				<?php endif; ?>
			</td>
		</tr>
	<?php endforeach; ?>
</table>
