<table style="border: 1px solid">
	<caption>To Be Allocated</caption>
    <tr style="background-color: skyblue">
		<th style="text-align: center">Nama</th>
        <th style="text-align: center">Email</th>
        <th style="text-align: center">HP</th>
        <th style="text-align: center">Alamat</th>
        <th style="text-align: center"></th>
    </tr>
    <?php foreach ($allocation->schedules as $i => $detail): ?>
        <tr style="background-color: azure">
            <td style="width: auto">
                <?php echo CHtml::activeHiddenField($detail, "[$i]allocation_class_id"); ?>
				<?php echo CHtml::activeHiddenField($detail, "[$i]allocation_request_detail_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'allocationRequestDetail.user.information.full_name')); ?>
            </td>
			
            <td style="text-align: center; width: 5%">
                <?php echo CHtml::encode(CHtml::value($detail, 'allocationRequestDetail.user.email')); ?>
            </td>
			
            <td style="text-align: center; width: 10%">
                <?php echo CHtml::encode(CHtml::value($detail, 'allocationRequestDetail.user.information.mobile_phone')); ?>
            </td>
            <td style="text-align: center; width: 5%">
                <?php echo CHtml::encode(CHtml::value($detail, 'allocationRequestDetail.user.information.address')); ?>
            </td>
            <td style="width: 5%">
                <?php //if ($detail->isNewRecord): ?>
                    <?php 
//					echo CHtml::button('Delete', array(
//                        'onclick' => '$.ajax({
//							type: "POST",
//							url: "' . CController::createUrl('ajaxHtmlRemoveAllocationSchedule', array('id' => $allocation->class->id, 'index' => $i)) . '",
//							data: $("form").serialize(),
//							success: function(html) {
//								$("#detail_div").html(html);
//								$.ajax({
//									type: "POST",
//									dataType: "JSON",
//									url: "' . CController::createUrl('ajaxJsonRoomAllocationInfo', array('id' => $allocation->class->id)) . '",
//									data: $("form").serialize(),
//									success: function(data) {
//										$("#allocated").html(data.allocated);
//										$("#toBeAllocated").html(data.toBeAllocated);
//										$("#remaining").html(data.remaining);
//									},
//								});
//							},
//						});',
//                    )); ?>
                <?php //else: ?>
                    <?php //echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
                <?php //endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>