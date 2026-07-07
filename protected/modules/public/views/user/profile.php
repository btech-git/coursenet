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
		<span class="breadcumbs-content">Profile</span>
	</div>
</div>
<div class="container bg" style="z-index: 1;" >
	<section class="ac-container" >
		<div class="container profile" style="padding: 20px 10px;">
			
			<div class="top-profile">
				<?php $this->renderPartial('_top_profile'); ?>
			</div>
			<br/>
			
			<div class="profile-center">
				<div class="left-profile">
					<?php if($user->information->file_extension==null):?>
						<img src="css/images/logo/no-photo.jpg" alt="" class=""/>
					<?php else: ?>
						<img src="<?php echo CHtml::encode($user->information->file_extension)?>" alt="" class=""/>
					<?php endif;?>
					
					<br/>
					<?php echo CHtml::link('Change Picture', array('/public/user/changePicture', 'id'=>Yii::app()->user->id), array('class'=>'link-decoration-profile')); ?>
					
				</div>
				<div class="right-profile">
					
					<table>
						<tr>
							<td style="vertical-align: middle; text-align: left;" class="td-title">Nama</td>
							<td>:</td>
							<td>&nbsp;</td>
							<td class="profile-field"><?php echo CHtml::encode($user->information->full_name) ?></td>
						</tr>
						<tr>
							<td style="vertical-align: middle; text-align: left;">Email</td>
							<td>:</td>
							<td>&nbsp;</td>
							<td class="profile-field"><?php echo CHtml::encode($user->email) ?></td>
						</tr>
						<tr>
							<td style="vertical-align: middle; text-align: left;">Tempat / Tanggal Lahir</td>
							<td>:</td>
							<td>&nbsp;</td>
							<td class="profile-field"><?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", $user->information->date_of_birth)) ?></td>
						</tr>
						<tr>
							<td style="vertical-align: middle; text-align: left;">Handphone / Telp Rumah</td>
							<td>:</td>
							<td>&nbsp;</td>
							<td class="profile-field"><?php echo CHtml::encode($user->information->phone) ?></td>
						</tr>
						<tr>
							<td style="vertical-align: top; text-align: left;">Alamat</td>
							<td>:</td>
							<td>&nbsp;</td>
							<td class="profile-field"><?php echo CHtml::encode($user->information->address) ?></td>
						</tr>
					
						<?php if($user->user_category_id==3): ?>
							<?php $this->renderPartial('_profile_student', array(
								'user' => $user,
							)); ?>
						<?php else: ?>
							<?php $this->renderPartial('_profile_instructor', array(
								'user' => $user,
							)); ?>
						<?php endif; ?>
						
						<tr>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
						
						<tr>
							<td colspan="2" style="text-align: center;">
								<?php echo CHtml::link('Edit Profile', array('/public/user/update', 'id'=>Yii::app()->user->id), array('class'=>'link-decoration-profile')); ?>
							</td>
							<td colspan="2" style="text-align: center;">
								<?php echo CHtml::link('Change Password', array('/public/user/changePassword', 'id'=>Yii::app()->user->id), array('class'=>'link-decoration-profile')); ?>
							</td>
						</tr>
					</table>
				</div>
				<div id="clear"></div>
				<br/><br/>
			</div>
		</div>
	</section>
</div>
