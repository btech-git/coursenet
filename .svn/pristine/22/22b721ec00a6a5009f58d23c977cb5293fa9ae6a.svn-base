<div class="form">

    <?php echo CHtml::beginForm(); ?>
    <div class="container">
        <div class="span-12">
			
			<div class="row">
				<?php echo CHtml::label('Allocation Class #', false); ?>
				<span id="code_number">
					<?php echo CHtml::encode($allocation->class->getCodeNumber(AllocationClass::CN_CONSTANT)); ?>
				</span>	
				
			</div>
			
            <div class="row">
                <?php echo CHtml::label('Tanggal Mulai Kelas', false); ?>
				<?php echo CHtml::encode($allocation->class->date_start); ?>
                <?php 
//				$this->widget('zii.widgets.jui.CJuiDatePicker', array(
//                    'model' => $allocation->class,
//                    'attribute' => 'date_start',
//                    // additional javascript options for the date picker plugin
//                    'options' => array(
//                        'dateFormat' => 'yy-mm-dd',
//                    ),
//                    'htmlOptions' => array(
//                        'readonly' => true,
//                    ),
//                )); ?>
                <?php echo CHtml::error($allocation->class, 'date_start'); ?>
            </div>

			<div class="row">
                <?php echo CHtml::label('Materi', false); ?>
                <?php //echo CHtml::activeDropDownList($allocation->class, 'material_id', CHtml::listData(Material::model()->findAll('id NOT IN (SELECT material_id FROM tblcn_material WHERE material_id IS NOT NULL)'), 'id', 'name'), array('empty' => '-- Pilih Materi --',
//					'onchange' => '
//						$.ajax({
//							type: "POST",
//							url: "' . CController::createUrl('ajaxHtmlResetAllocationSchedules', array('id' => $allocation->class->id)) . '",
//							data: $("form").serialize(),
//							success: function(html) {
//								$("#detail_div").html(html);
//								$.ajax({
//									type: "POST",
//									dataType: "JSON",
//									url: "' . CController::createUrl('ajaxJsonRoomAllocationInfo', array('id' => $allocation->class->id)) . '",
//									data: $("form").serialize(),
//									success: function(data) {
//										$("#allocated").html(data.allocated);
//										$("#toBeAllocated").html(data.toBeAllocated);
//										$("#remaining").html(data.remaining);
//										$("#code_number").html(data.codeNumber);
//									},
//								});
//							},
//						});
//						$("#allocation-request-grid").yiiGridView("update", {
//							data: $("form").serialize()
//						});
//					',
//				)); ?>
				<?php echo CHtml::encode(CHtml::value($allocation->class, 'schedulePackageShift.schedulePackage.material.name')); ?>
                <?php //echo CHtml::error($allocation->class, 'material_id'); ?>
            </div>
			
			<?php $user_id='3'; ?>
			<div class="row">
				<?php echo CHtml::activeLabelEx($allocation->class, 'instructor'); ?>
				<?php if ($allocation->class): ?>
					<?php echo CHtml::activeDropDownList($allocation->class, 'user_id_instructor', CHtml::listData(User::model()->findAll(array(
							'condition'=>'user_category_id=2',
							)), 'id', 'information.full_name'), array('empty' => '-- Pilih Instruktur --',
						
					)); ?>
					<?php echo CHtml::error($allocation->class, 'user_id_instructor'); ?>
				<?php else: ?>
					<?php echo CHtml::encode(CHtml::value($allocation->class, 'userIdInstructor.information.full_name')); ?>
				<?php endif;?>
			</div>
        </div>

        <div class="span-12 last">
            <div class="row">
				<?php echo CHtml::label('Waktu', false); ?>
				<?php //if ($allocation->class->isNewRecord): ?>
					<?php //echo CHtml::activeDropDownList($allocation->class, 'shift_package_id', CHtml::listData(ShiftPackage::model()->findAll(), 'id', 'shiftDetail'), array('empty' => '-- Pilih Waktu --')); ?>
					<?php //echo CHtml::error($allocation->class, 'shift_package_id'); ?>
				<?php //else: ?>
					<?php echo CHtml::encode(CHtml::value($allocation->class, 'schedulePackageShift.schedulePackageShiftDetail')); ?>
				<?php //endif;?>
            </div>
            <div class="row">
                <?php echo CHtml::label('Ruangan', false); ?>
				<?php //if ($allocation->class->isNewRecord): ?>
					<?php 
//					echo CHtml::activeDropDownList($allocation->class, 'room_id', CHtml::listData(Room::model()->findAll(), 'id', 'detail'), array('empty' => '-- Pilih Ruangan --',
//						'onchange' => '
//							$.ajax({
//								type: "POST",
//								dataType: "JSON",
//								url: "' . CController::createUrl('ajaxJsonRoomAllocationInfo', array('id' => $allocation->class->id)) . '",
//								data: $("form").serialize(),
//								success: function(data) {
//									$("#allocated").html(data.allocated);
//									$("#toBeAllocated").html(data.toBeAllocated);
//									$("#remaining").html(data.remaining);
//								},
//							});
//						',
//					)); ?>
					<?php echo CHtml::error($allocation->class, 'room_id'); ?>
				<?php //else: ?>
					<?php echo CHtml::encode(CHtml::value($allocation->class, 'room.detail')); ?>
				<?php //endif;?>
				
				<?php $maxCapacity = empty($allocation->class->room_id) ? 0 : $allocation->class->room->capacity; ?>
				<?php $allocated = count($allocation->class->allocationClassRequests); ?>
				<?php $toBeAllocated = count($allocation->schedules); ?>
				<div>
					Allocated:
					<span id="allocated">
						<?php echo $allocated; ?>
					</span>
				</div>
				<div>
					To Be Allocated:
					<span id="toBeAllocated">
						<?php echo $toBeAllocated; ?>
					</span>
				</div>
				<div>
					Remaining:
					<span id="remaining">
						<?php echo $maxCapacity - $allocated - $toBeAllocated; ?>
					</span>
				</div>
            </div>
        </div>
    </div>

    <hr />

<!--    <div class="row">
        <?php //echo CHtml::button('Tambah Murid', array('name' => 'Search', 'onclick' => '$("#search-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#search-dialog").dialog("open"); return false; }')); ?>
        <?php //echo CHtml::hiddenField('AllocationRequestId'); ?>
    </div>-->
	
	<div class="row">
		<?php echo CHtml::error($allocation->class, 'error'); ?>
   </div>

	<div>
        <?php $this->renderPartial('_allocatedDetail', array('allocation' => $allocation)); ?>
    </div>
	
    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('allocation' => $allocation)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>

</div><!-- form -->

<div>
    <?php
//    $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
//        'id' => 'search-dialog',
//        // additional javascript options for the dialog plugin
//        'options' => array(
//            'title' => 'Request',
//            'autoOpen' => false,
//            'width' => 'auto',
//            'modal' => true,
//        ),
//    ));
    ?>
    <?php
//    $this->widget('zii.widgets.grid.CGridView', array(
//        'id' => 'allocation-request-grid',
//        'dataProvider' => $allocationRequestDataProvider,
//		'filter' => $allocationRequest,
//        'selectionChanged' => 'js:function(id) {
//            $("#AllocationRequestId").val($.fn.yiiGridView.getSelection(id));
//            $("#search-dialog").dialog("close");
//            $.ajax({
//                type: "POST",
//                url: "' . CController::createUrl('ajaxHtmlAddAllocationRequest', array('id' => $allocation->class->id)) . '",
//                data: $("form").serialize(),
//                success: function(html) {
//					$("#detail_div").html(html);
//					$.ajax({
//						type: "POST",
//						dataType: "JSON",
//						url: "' . CController::createUrl('ajaxJsonRoomAllocationInfo', array('id' => $allocation->class->id)) . '",
//						data: $("form").serialize(),
//						success: function(data) {
//							$("#allocated").html(data.allocated);
//							$("#toBeAllocated").html(data.toBeAllocated);
//							$("#remaining").html(data.remaining);
//						},
//					});
//				},
//            });
//        }',
//        'columns' => array(
//            'user.information.full_name',
//			'allocationRequest.material.name',
//			'allocationRequest.shiftPackageIdMain.shiftDetail',
//			'allocationRequest.shiftPackageIdAlternative.shiftDetail',
//        ),
//    ));
    ?>

<?php //$this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
</div>