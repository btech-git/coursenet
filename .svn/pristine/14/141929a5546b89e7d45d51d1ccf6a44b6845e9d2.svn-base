<?php
/* @var $this UserController */
/* @var $model User */

$this->breadcrumbs=array(
	'Users'=>array('index'),
	$model->id,
);

$this->menu=array(
	array('label'=>'List User', 'url'=>array('index')),
	array('label'=>'Create User', 'url'=>array('create')),
	array('label'=>'Update User', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete User', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage User', 'url'=>array('admin')),
);
?>

<h1>View User #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'email',
		'activation_code',
		array(
			'label'=>'Category',
			'value'=>$model->userCategory->name,
		),
		array(
			'label'=>'Full Name',
			'value'=>$model->information->full_name,
		),
		array(
			'label'=>'Date of Birth',
			'value'=>Yii::app()->dateFormatter->format("d MMMM yyyy", $model->information->date_of_birth),
		),
		array(
			'label'=>'Address',
			'value'=>$model->information->address,
		),
		array(
			'label'=>'Phone',
			'value'=>$model->information->phone,
		),
		array(
			'label'=>'Mobile Phone',
			'value'=>$model->information->mobile_phone,
		),
		array(
			'label'=>'Parent Name',
			'value'=>$model->information->parent_name,
		),
		array(
			'label'=>'Education',
			'value'=>$model->information->education,
		),
		array(
			'label'=>'University',
			'value'=>$model->information->university,
		),
		array(
			'label'=>'Major',
			'value'=>$model->information->major,
		),
		array(
			'label'=>'NPWP',
			'value'=>$model->information->npwp,
		),
		array(
			'label'=>'Bank Name',
			'value'=>$model->information->bank_name,
		),
		array(
			'label'=>'Bank Branch',
			'value'=>$model->information->bank_branch,
		),
		array(
			'label'=>'Bank Account Number',
			'value'=>$model->information->bank_account_number,
		),
		array(
			'label'=>'Bank Account Name',
			'value'=>$model->information->bank_account_name,
		),
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
		
	),
)); ?>
