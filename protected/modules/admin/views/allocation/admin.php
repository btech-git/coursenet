<h1>Kelola Data Alokasi Kelas</h1>
<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
</div>
<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'purchase-grid',
	'dataProvider'=>$dataProvider,
	'filter'=>$allocation,
	'columns'=>array(
		array(
			'header' => 'Tanggal',
			'name' => 'date_start',
			'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date_start)'
		),
//		array(
//			'name' => 'material_id',
//			'filter' => CHtml::listData(Material::model()->findAll(), 'id', 'name'),
//			'value' => '$data->material->name',
//		),
		array(
			'name' => 'room_id',
			'filter' => CHtml::listData(Room::model()->findAll(), 'id', 'name'),
			'value' => '$data->room->name',
		),
		array(
			'name'=>'is_inactive',
			'filter' => array(ActiveRecord::ACTIVE=>'Active', ActiveRecord::INACTIVE=>'Inactive'),
			'value'=>'$data->status',
		),
		array(
			'class'=>'CButtonColumn',
			'template'=>'{view}{update}{delete}',
		),
	),
)); ?>
