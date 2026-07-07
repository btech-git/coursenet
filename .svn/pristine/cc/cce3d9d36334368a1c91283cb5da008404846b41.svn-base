<h1>Data Pembayaran</h1>
<div id="link">
    <?php echo CHtml::link('Create', array('create'), array('target'=>'_blank')); ?>
</div>

<?php $this->widget('zii.widgets.grid.CGridView', array(
    'id'=>'payment-grid',
    'dataProvider'=>$dataProvider,
    'filter'=>$model,
    'columns'=>array(
        array(
            'name' => 'cn_ordinal',
            'header' => 'Payment #',
            'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; /' . PaymentHeader::CN_CONSTANT . '/ &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::activeDropDownList($model, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
						'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
            'value' => '$data->getCodeNumber(PaymentHeader::CN_CONSTANT)',
            'htmlOptions' => array('style' => 'width: 200px'),
        ),
        array(
			'header' => 'Tanggal',
			'name' => 'date',
//			'filter'=>CHtml::activeTextField($model, 'date'),
			'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)',
			'htmlOptions' => array('style' => 'width: 100px'),
		),
		array(
			'header' => 'Note',
			'name' => 'note'
		),
		array(
			'header' => 'Total Amount',
			'name' => 'amount',
			'filter' => false, //CHtml::activeTextField($model, 'grandTotal'),
			'value' => 'Yii::app()->numberFormatter->format("#,##0", CHtml::value($data, "grandTotal"))',
			'htmlOptions' => array(
				'style' => 'text-align: right'
			),
		),
        array(
            'name'=>'is_inactive',
            'filter' => array(ActiveRecord::ACTIVE=>'Active', ActiveRecord::INACTIVE=>'Inactive'),
            'value'=>'$data->status',
        ),
        array(
            'class'=>'CButtonColumn',
            'updateButtonUrl'=>'CHtml::normalizeUrl(array("update", "id"=>$data->id))',
        ),
    ),
)); ?>
