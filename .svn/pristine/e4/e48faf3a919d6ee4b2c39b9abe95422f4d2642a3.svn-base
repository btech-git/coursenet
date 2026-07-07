<?php foreach ($model->emails as $i => $item): ?>
<div class="row-online-request-box">
	<div class="row-online-request-box-header">
		<span style="padding-left: 10px">Student <?php echo $i+1; ?></span>
	</div>
	<table> 
		<tr>
			<td>Email</td>
			<td>:</td>
			<td><?php echo CHtml::textField("Email[$i]", $item[0]); ?></td>
			<td colspan="3" style="text-align: right;">
				<?php echo CHtml::button('Delete', array(
					'onclick'=>CHtml::ajax(array(
						'type'=>'POST',
						'url'=>CController::createUrl('ajaxHtmlRemoveDetail', array('id'=>$model->header->id, 'index'=>$i)),
						'update'=>'#detail_div',
					)),
				)); ?>
			</td>
		</tr>
		<tr>
			<td></td>
			<td></td>
			<td><?php echo CHtml::encode($item[1]); ?></td>
			<td></td>
		</tr>
	</table>
</div>
<br/>
<?php endforeach; ?>



