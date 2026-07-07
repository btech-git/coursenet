<?php $allocationClassRequests = AllocationClassRequest::model()->findAllByAttributes(array('allocation_class_id' => $allocation->class->id)); ?>

<table style="border: 1px solid">
	<caption>Allocated</caption>
    <tr style="background-color: skyblue">
		<th style="text-align: center">Nama</th>
        <th style="text-align: center">Email</th>
        <th style="text-align: center">HP</th>
        <th style="text-align: center">Alamat</th>
    </tr>
    <?php foreach ($allocationClassRequests as $allocationClassRequest): ?>
        <tr style="background-color: azure">
            <td style="width: auto">
                <?php echo CHtml::encode(CHtml::value($allocationClassRequest, 'allocationRequestDetail.user.information.full_name')); ?>
            </td>
            <td style="text-align: center; width: 5%">
                <?php echo CHtml::encode(CHtml::value($allocationClassRequest, 'allocationRequestDetail.user.email')); ?>
            </td>
            <td style="text-align: center; width: 10%">
                <?php echo CHtml::encode(CHtml::value($allocationClassRequest, 'allocationRequestDetail.user.information.mobile_phone')); ?>
            </td>
            <td style="text-align: center; width: 5%">
                <?php echo CHtml::encode(CHtml::value($allocationClassRequest, 'allocationRequestDetail.user.information.address')); ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>