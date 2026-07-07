<table>
	<tr>
		<th>Request #</th>
		<th>Material</th>
		<th>Shift Package Main</th>
		<th>Shift Package Alternative</th>
		<th>Name</th>
		<th>Email</th>
		<th>Phone</th>
		<th></th>
	</tr>
	
	<?php foreach ($allocationRequestDetails as $allocationRequestDetail): ?>
		<tr>
			<td><?php echo CHtml::encode($allocationRequestDetail->allocationRequest->getCodeNumber(AllocationRequest::CN_CONSTANT)); ?></td>
			<td><?php echo CHtml::encode(CHtml::value($allocationRequestDetail, 'allocationRequest.schedulePackageShiftIdMain.schedulePackage.material.name')); ?></td>
			<td><?php echo CHtml::encode(CHtml::value($allocationRequestDetail, 'allocationRequest.schedulePackageShiftIdMain.schedulePackageShiftDetail')); ?></td>
			<td><?php echo CHtml::encode(CHtml::value($allocationRequestDetail, 'allocationRequest.schedulePackageShiftIdAlternative.schedulePackageShiftDetail')); ?></td>
			<td><?php echo CHtml::encode(CHtml::value($allocationRequestDetail, 'user.information.full_name')); ?></td>
			<td><?php echo CHtml::encode(CHtml::value($allocationRequestDetail, 'user.email')); ?></td>
			<td><?php echo CHtml::encode(CHtml::value($allocationRequestDetail, 'user.information.phone')); ?></td>
			<td><?php echo CHtml::checkBox("AllocationRequestDetailIds[]", false, array('value' => $allocationRequestDetail->id)); ?></td>
		</tr>
	<?php endforeach; ?>
	
</table>