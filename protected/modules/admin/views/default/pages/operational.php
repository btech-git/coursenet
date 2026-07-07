<?php
	$this->pageTitle = Yii::app()->name . ' - Operational';
	$this->breadcrumbs = array(
		'Course-Net',
	);
?>
<h1>Operasional</h1>

<div class="form">
	<fieldset>
		<legend>Transaksi</legend>
		<ul style="display: table-cell; width: 800px">
			<li style="width: 50%">
				<?php echo CHtml::link('Online Request', array('/admin/allocationRequest/admin')); ?>
				<br class="clear" /><br class="clear" />
			</li>
			<li style="width: 50%">
				<?php echo CHtml::link('Alokasi Kelas', array('/admin/allocation/request')); ?>
				<br class="clear" /><br class="clear" />
			</li>
			<li style="width: 50%">
				<?php echo CHtml::link('Absensi Kelas', array('/admin/classAttendance/view')); ?>
				<br class="clear" /><br class="clear" />
			</li>
		</ul>
	</fieldset>
	
	<fieldset>
		<legend>Finance</legend>
		<ul style="display: table-cell; width: 800px">
			<li style="width: 50%">
				<?php echo CHtml::link('Pembayaran Installment', array('/admin/payment/admin')); ?>
				<br class="clear" /><br class="clear" />
			</li>
			<li style="width: 50%">
				<?php echo CHtml::link('List Payment Status', array('/admin/allocationRequest/listPaymentStatus')); ?>
				<br class="clear" /><br class="clear" />
			</li>
		</ul>
	</fieldset>
	
	<fieldset>
		<legend>Master</legend>
		<ul style="display: table-cell; width: 800px">
			<li style="width: 50%">
				<?php echo CHtml::link('Data Materi', array('/admin/material/admin')); ?>
				<br class="clear" /><br class="clear" />
			</li>
			<li style="width: 50%">
				<?php echo CHtml::link('Data Ruangan', array('/admin/room/admin')); ?>
				<br class="clear" /><br class="clear" />
			</li>
			<li style="width: 50%">
				<?php echo CHtml::link('Data Paket Jadwal', array('/admin/schedulePackage/admin')); ?>
				<br class="clear" /><br class="clear" />
			</li>
			<li style="width: 50%">
				<?php echo CHtml::link('Data Promo', array('/admin/promotion/admin')); ?>
				<br class="clear" /><br class="clear" />
			</li>
			<li style="width: 50%">
				<?php echo CHtml::link('Data Program', array('/admin/program/admin')); ?>
				<br class="clear" /><br class="clear" />
			</li>
		</ul>
	</fieldset>
</div>