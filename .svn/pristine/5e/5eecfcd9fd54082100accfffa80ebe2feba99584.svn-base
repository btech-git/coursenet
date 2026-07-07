<?php Yii::app()->clientScript->registerScript('testimonial', ''); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/jquery.dropotron.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/skel-layers.min.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/init.js'); ?>

<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->request->baseUrl . '/js/modernizr.custom.29473.js'); ?>
<br/><br/>
<div class="top-separator">
	<div class="top-separator-breadcumbs">
		<?php echo CHtml::link('Home', array('/public/default/index'), array('class'=>'breadcumbs-home')); ?>
		>
		<span class="breadcumbs-content">Online Request</span>
	</div>
</div>
<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'allocation-request-form',
	'enableAjaxValidation'=>false,
)); ?>


	<?php echo $form->errorSummary($model->header); ?>
	
	
<div class="container wrap" style="z-index: 1;" >
	<section class="ac-container" >
		<div class="container testimonial">
			<div class="contact-title"><h2>ONLINE REQUEST</h2></div>
			<div class="title-line">&nbsp;</div>
			<br/>
			<div class="online-request-center">
				
				<div class="row-online-request">
					<div class="row-online-request-basic">
						<table>
							<tr>
								<td class="online-request-label">Materi</td>
								<td class="online-request-separator">:</td>
								<td class="online-request-input"><?php echo CHtml::dropDownList('material_id',false, CHtml::listData(Material::model()->findAll('id NOT IN (SELECT material_id FROM tblcn_material WHERE material_id IS NOT NULL)'), 'id', 'name'), array(
										'empty' => '--Pilih Materi--',
										 'onchange' => '
												 $.ajax({
													type: "POST",
													url: "' . CController::createUrl('selectMaterial') . '",
													data: $("form").serialize(),
													success: function(data) {
														$("#schedule_package_id").html(data);
														$("#AllocationRequest_schedule_package_shift_id_main").html("");
														$("#AllocationRequest_schedule_package_shift_id_alternative").html("");
													},
												});
											',
									)); ?>
								</td>
							</tr>
						</table>
					</div>
					<div id="clear"></div>
				</div>
				
				<div class="row-online-request">
					<div class="row-online-request-basic">
						<table>
							<tr>
								<td class="online-request-label">Paket Jadwal</td>
								<td class="online-request-separator">:</td>
								<td class="online-request-input">	<?php echo CHtml::dropDownList('schedule_package_id',false, array(), array(
											'empty' => '--Pilih Paket Jadwal--',
											 'onchange' => '
													 $.ajax({
														type: "POST",
														url: "' . CController::createUrl('selectSchedulePackage') . '",
														data: $("form").serialize(),
														success: function(data) {
															$("#AllocationRequest_schedule_package_shift_id_main").html(data);
															$("#AllocationRequest_schedule_package_shift_id_alternative").html(data);
														},
													});
												',
										)); ?>
								</td>
							</tr>
						</table>
					</div>
					<div id="clear"></div>
				</div>
				
				<div class="row-online-request">
					<h1 class="h1 online-request-title">PAKET JADWAL</h1>
					<div class="row-online-request-box">
						<div class="row-online-request-box-header">
							<span style="padding-left: 10px; font-weight: bold;">Alternatif 1</span>
						</div>
						<table>
							<tr>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td class="online-request-label">Shift Package</td>
								<td class="online-request-separator">:</td>
								<td class="online-request-input">
									<?php echo $form->dropDownList($model->header,'schedule_package_shift_id_main', array(), array(
										'empty' => '--Pilih Waktu Utama--',
										 'ajax' => array(
														 'type'=>'POST',
														 'url'=>CController::createUrl('allocationRequest/selectShiftMain'), 
														 'update'=>'#'.CHtml::activeId($model->header,'schedule_package_shift_id_alternative'), 
														 'beforeSend'=>'function() { 
														   $("#AllocationRequest_schedule_package_shift_id_alternative").find("option").remove();
														 }', 
													)
									)); ?>
								</td>
							</tr>

						</table>
					</div>
					<br/>
					<div class="row-online-request-box">
						<div class="row-online-request-box-header">
							<span style="padding-left: 10px; font-weight: bold;">Alternatif 2</span>
						</div>
						<table>
							<tr>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td class="online-request-label">Shift Package Alternatif</td>
								<td class="online-request-separator">:</td>
								<td class="online-request-input">
									<?php echo $form->dropDownList($model->header,'schedule_package_shift_id_alternative', array(), array(
										'empty' => '--Pilih Waktu Alternatif--'
									)); ?>
								</td>
							</tr>
							
						</table>
					</div>
					<div id="clear"></div>
				</div>
				
				<div class="row-online-request">
					<div class="row-online-request-basic">
						<table>
							<tr>
								<td class="online-request-label">Installment / Cash</td>
								<td class="online-request-separator">:</td>
								<td class="online-request-input"><?php echo CHtml::activeDropDownList($model->header, 'is_installment', array(ActiveRecord::ACTIVE => 'Cash', ActiveRecord::INACTIVE => 'Installment')) ?>
								</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td class="online-request-label">Promosi</td>
								<td class="online-request-separator">:</td>
								<td class="online-request-input"><?php echo $form->dropDownList($model->header,'promotion_id', CHtml::listData(Promotion::model()->findAll(), 'id', 'name'), array(
										'empty' => '-- Pilih Promosi --',
											 'ajax' => array(
											 'type'=>'POST',
											'url' => CController::createUrl('ajaxAddDetails',array('id' => $model->header->id,)),
											 'success' => 'function(html){
													$("#detail_div").html(html);
												}',
											
										   )	
									)); ?>
								</td>
							</tr>
						</table>
					</div>
					<div id="clear"></div>
				</div>
				
				<div class="row-online-request-box">
					<div class="row-online-request-box-header">
						<span style="padding-left: 10px">Student 1</span>
					</div>
						<table>
							<tr>
								<td>Nama</td>
								<td>:</td>
								<td><?php echo CHtml::encode($userActive->information->full_name); ?></td>
							</tr> 
							<tr>
								<td>Email</td>
								<td>:</td>
								<td><?php echo CHtml::encode($userActive->email); ?></td>
							</tr>


						</table>
				</div>
				<br/>
<!--				<div class="row-online-request">
					<div class="row-online-request-basic">
						<table>
							<tr>
								<td colspan="4" id="addStudent">
									
										<?php 
//										echo CHtml::button('Add Student', array(
//											'name' => 'student-detail',
//											'onclick' => CHtml::ajax(array(
//												'type' => 'POST',
//												'url' => CController::createUrl('ajaxAddDetail',array('id' => $model->header->id,)),
//												'success' => 'function(html){
//													$("#detail_div").html(html);
//												}'
//
//											))
//										)); ?>
		
								</td>
								
							</tr>
						</table>
					</div>
					<div id="clear"></div>
				</div>	-->
				<div id="detail_div">
					<?php $this->renderPartial('_detail', array('model' => $model)); ?>
				</div>
				<div class="row-online-request">
					<div class="row-online-request-basic">
						<table>
							<tr>
								<td colspan="4">
									<?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?', 'class' => 'btn-registration update')); ?>
								</td>
								
							</tr>
						</table>
					</div>
					<div id="clear"></div>
				</div>
			
			</div>
		</div>
	</section>
</div>

	
	
	

<?php $this->endWidget(); ?>

</div><!-- form -->