<table style="border: 1px solid">
	<tr style="background-color: skyblue">
		<th style="text-align: center">Payment Category</th>
		<th style="text-align: center">Amount</th>
		<th style="text-align: center">Memo</th>
		<th style="text-align: center; width: 5%"></th>
	</tr>
	<?php foreach ($model->details as $i => $detail): ?>		
		<tr style="background-color: azure">
			<td style="text-align: center"><!--Payment Category-->
				<?php echo CHtml::activeDropDownList($detail, "[$i]payment_category_id", 
					CHtml::listData(PaymentCategory::model()->findAll(), 'id', 'name'),
					array(
						'empty' => '-Select Category-'
					)); ?>
			</td>
			
			<td style="text-align: center"><!--Amount-->
				<?php echo CHtml::activeTextField($detail, "[$i]amount", array('size' => 20, 'maxlength' => 18,
					'onchange' => '$.ajax({
						type: "POST",
						dataType: "JSON",
						url: "'. CController::createUrl('ajaxJsonTotal', array('id' => $model->header->id)). '",
						data: $(form).serialize(),
						success: function (data){
							$("#grand_total").html(data.grandTotal);
						}
					})'
				)); ?>
			</td>
			
			<td style="text-align: center"><!--Memo-->
				<?php echo CHtml::activeTextField($detail, "[$i]memo", array('size' => 60, 'maxlength' => 60)); ?>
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
	
    <tr style="background-color: aquamarine">
        <td style="font-weight: bold">
            Grand Total:
        </td>
        <td colspan="3" style="font-weight: bold">
			<span id="grand_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $model->getGrandTotal())); ?>
            </span>
		</td>
    </tr>
	
</table>