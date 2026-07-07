
<?php foreach ($items as $item): ?>

<div class="detail-gallery-admin">
	<?php echo CHtml::image(Yii::app()->baseUrl. '/images/program/gallery/'.$item->file_extension, '', array('width' => '100%' )); ?>
	<br/><br/>
	<center>
		<?php echo CHtml::link('Update', array('/admin/programGallery/update', 'id'=> $item->id), array('class'=>'btn-click')); ?>
		<?php echo CHtml::link('Delete', '#', array('class'=>'btn-click', 'submit'=>array('/admin/program/deleteGallery', 'id'=> $item->id), 'confirm'=>'Are you sure you want to delete this item?')); ?>			
	</center>
	<br/>
</div>
<?php endforeach; ?>