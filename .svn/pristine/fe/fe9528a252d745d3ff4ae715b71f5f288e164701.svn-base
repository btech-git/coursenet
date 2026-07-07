<table style="border: 1px solid">
	<tr style="background-color: skyblue">
		<th style="text-align: center">Email</th>
		<th style="text-align: center">Name</th>
		<th>Unit Price</th>
		<th style="text-align: center"></th>
	</tr>
	<?php foreach ($model->details as $i => $detail): ?>
        <tr style="background-color: azure">
			
			<td style="text-align:center">
				<?php echo CHtml::activeHiddenField($detail, "[$i]user_id"); ?>
				<?php echo CHtml::encode($detail->user->email); ?>
			</td>
			<td style="text-align:center">
				<?php echo CHtml::encode($detail->user->information->full_name); ?>
			</td>
			
			<td>
				<?php echo CHtml::activeTextField($detail, "[$i]unit_price"); ?>
			</td>
			
			<td style="width: 5%">
				<?php if ($detail->isNewRecord): ?>
					<?php echo CHtml::button('Delete', array(
						'onclick'=>'$.ajax({
							type: "POST",
							url: "' . CController::createUrl('ajaxHtmlRemoveDetail', array('id' => $model->header->id, 'index' => $i)) . '",
							data: $("form").serialize(),
							success: function(html) {
								$("#detail_div").html(html);
								$.ajax({
									type: "POST",
									dataType: "JSON",
									url: "' . CController::createUrl('ajaxJsonRemaining', array('id' => $model->header->id)) . '",
									data: $("form").serialize(),
									success: function(data) {
										$("#remaining").html(data.remaining);

									},
								});
							},
						});',
					)); ?>
				<?php else: ?>
					<?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
				<?php endif; ?>
			</td>
			
        </tr>
	<?php endforeach; ?>
	
	
</table>