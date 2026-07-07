<table style="border: 1px solid">
	<tr style="background-color: skyblue">
		<th style="text-align: center; width: 30%">Full Name</th>
		<th style="text-align: center; width: 30%">Email</th>
		<th style="text-align: center">Memo</th>
		<th style="width: 5%"></th>
	</tr>
	<?php foreach ($model->details as $i => $detail): ?>		
		<tr style="background-color: azure">
			<td><!--full name-->
				<?php echo CHtml::activeHiddenField($detail, "[$i]allocation_class_request_id"); ?>
				<?php echo CHtml::encode(CHtml::value($detail, 'allocationClassRequest.allocationRequestDetail.user.information.full_name')); ?>
			</td>
			
			<td><!--email-->
				<?php echo CHtml::encode(CHtml::value($detail, 'allocationClassRequest.allocationRequestDetail.user.email')); ?>
			</td>
			
			<td><!--Memo-->
				<?php echo CHtml::activeTextField($detail, "[$i]memo", array('size' => 50, 'maxlength' => 60)); ?>
			</td>
			
			<td>
				<?php if ($detail->isNewRecord): ?>
					<?php
					echo CHtml::button('Delete', array(
						'onclick' => CHtml::ajax(array(
							'type' => 'POST',
							'url' => CController::createUrl('ajaxHtmlRemoveDetail', array('id' => $model->header->id, 'index' => $i)),
							'update' => '#detail_div',
						)),
					));
					?>
				<?php else: ?>
					<?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
				<?php endif; ?>
			</td>
		</tr>
	<?php endforeach; ?>
</table>