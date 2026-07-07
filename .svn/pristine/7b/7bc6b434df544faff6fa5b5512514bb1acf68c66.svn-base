<?php
	//$model as a PaymentHeader model
?>

<h1>Payment View<?php //echo $this->id . '/' . $this->action->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		array(
			'label'=>'Pembelian #',
			'value'=>$model->getCodeNumber(PaymentHeader::CN_CONSTANT),
		),
		array(
			'label'=>'Tanggal',
			'value'=>Yii::app()->dateFormatter->format("d MMMM yyyy", $model->date),
		),
		array(
			'label'=>'Catatan',
			'value'=>$model->note,
		),
	),
)); ?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'payment-detail-grid',
	'dataProvider'=>$detailsDataProvider,
	'htmlOptions' => array(
		'margin' => '0px'
	),
	'columns'=>array(
		'amount'
	),
)); ?>

<table>
	<tr style="background-color: skyblue">
        <td style="font-weight: bold; width: 80%; text-align:right">Grand Total:</td>
        <td style="text-align: right; font-weight: bold">
			<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $model->grandTotal)); ?>
        </td>
    </tr>
	
</table>

<br />
<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
	<?php echo CHtml::link('Update', array('update', 'id' => $model->id)); ?>
	<?php echo CHtml::link('Manage', array('admin')); ?>
	<?php //echo CHtml::link('Print', array('memo', 'id'=>$model->id), array('target'=>'_blank')); ?>
</div>
