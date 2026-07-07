<?php

class UserController extends Controller
{
	public $layout = '/layout/publicMain';
	public $activePage = 'index';

	public function actionProfile($id)
	{
		if (!isset(Yii::app()->user->id) || Yii::app()->user->id !== $id)
		{
			$this->redirect(array('default/index'));
		}
		
		$this->activePage = 'profile';
		Yii::app()->session['activePage'] = $this->activePage;

		$user = User::model()->findByPk($id);

		$this->render('profile', array(
			'user' => $user,
		));
	}

	public function actionUpdate($id)
	{
		$this->activePage = 'profile';
		Yii::app()->session['activePage'] = $this->activePage;

		$model=$this->loadModel($id);
		$information = $this->loadModelInformation($model->information_id);
		
		if(isset($_POST['User'],$_POST['Information']))
		{
			$model->attributes=$_POST['User'];
			$information->attributes=$_POST['Information'];
			$information->timedate = date(DATE_ATOM);
			
			if ((int)$model->user_category_id === 2)
			{
				foreach ($model->workdaysList as $shiftId => $workdays)
				{
					foreach ($workdays as $day => $workday)
					{
						$model->workdaysList[$shiftId][$day] = isset($_POST['WorkdaysList'][$shiftId][$day]) ? 1 : 0;
					}

				}
			}
			
			$dbTransaction = Yii::app()->db->beginTransaction();
			try
			{
				$valid = $information->save();
				if ($valid)
				{
					$model->information_id = $information->id;  
					$valid = $model->save(true, array('user_category_id', 'email')) && $valid;
					
					if ($valid)
					{
						if ((int)$model->user_category_id === 2 )
						{
							foreach ($model->workdaysList as $shiftId => $workdays)
							{
								$userShiftWorkday = UserShiftWorkday::model()->findByAttributes(array('user_id'=>$model->id, 'shift_id' => $shiftId));
								$userShiftWorkday->user_id = $model->id;
								$userShiftWorkday->shift_id = $shiftId;
								$userShiftWorkday->is_monday = $workdays[0];
								$userShiftWorkday->is_tuesday = $workdays[1];
								$userShiftWorkday->is_wednesday = $workdays[2];
								$userShiftWorkday->is_thursday = $workdays[3];
								$userShiftWorkday->is_friday = $workdays[4];
								$userShiftWorkday->is_saturday = $workdays[5];
								$userShiftWorkday->is_sunday = $workdays[6];

								$valid = $userShiftWorkday->save(false) && $valid;
							}


							if ($valid)
							{

								$userMaterialsCurrent = UserMaterial::model()->findAllByAttributes(array('user_id'=>$model->id));
								foreach ($userMaterialsCurrent as $userMaterial)
								{
									$userMaterial->is_inactive = 1;
								}

								foreach ($userMaterialsCurrent as $userMaterial)
								$valid = $userMaterial->save(false) && $valid;
								
								$userMaterials = array();
								
								if($model->materialIds !== '')
								{

									foreach ($model->materialIds as $materialId)
									{
										$userMaterialModel = UserMaterial::model()->resetScope()->findByAttributes(array('material_id'=>$materialId, 'user_id' => $model->id));
										if(!$userMaterialModel)
										{
											$userMaterial = new UserMaterial();
											$userMaterial->user_id = $model->id;
											$userMaterial->material_id = $materialId;

											$userMaterials[] = $userMaterial;
										}
										else
										{
											$userMaterialModel->is_inactive = 0 ;
											$userMaterial = $userMaterialModel;
											$userMaterials[] = $userMaterial;
										}
									}
									foreach ($userMaterials as $userMaterial)
									$valid = $userMaterial->validate() && $valid;

									foreach ($userMaterials as $userMaterial)
									$valid = $userMaterial->save(false) && $valid;
								}
							}
						}
					}
				}
				
				if ($valid)
				{
					$dbTransaction->commit();
					$this->redirect(array('profile', 'id'=>$model->id));
				}
				else
					$dbTransaction->rollback();
			}
			catch (Exception $e)
			{
				$dbTransaction->rollback();
			}
			

		}

		$this->render('update', array(
			'model' => $model,
			'information' => $information,
		));
	}

	public function actionChangePassword($id)
	{
		$this->activePage = 'profile';
		Yii::app()->session['activePage'] = $this->activePage;

		$model = $this->loadModel($id);


		if (isset($_POST['User']))
		{
			$model->scenario = 'changePassword'; 
			$model->attributes = $_POST['User'];

			$dbTransaction = Yii::app()->db->beginTransaction();
			try
			{
				$valid = $model->save();

				if ($valid)
				{
					$dbTransaction->commit();
					$this->redirect(array( 'profile', 'id' => $model->id ));
				}
				else
					$dbTransaction->rollback();
			}
			catch (Exception $e)
			{
				$dbTransaction->rollback();
			}
		}

		$this->render('changePassword', array(
			'model' => $model,
		));
	}

	public function actionChangePicture($id)
	{
		$this->activePage = 'profile';
		Yii::app()->session['activePage'] = $this->activePage;
		
		$user = $this->loadModel($id);
		$model = $this->loadModelInformation($user->information_id);

		if (isset($_POST['Information']))
		{
			$model->attributes = $_POST['Information'];

			if ($model->save())
			{
				$this->redirect(array('profile', 'id'=>$user->id));
			}
		}

		$this->render('change_picture', array(
			'model'=>$model,
		));
	}
	
	public function actionSchedule($id)
	{
		$this->activePage = 'schedule';
		Yii::app()->session['activePage'] = $this->activePage;
		
		$criteria = new CDbCriteria;
		$criteria->with = array('allocationSchedules');
		$criteria->compare('allocationSchedules.user_id', $id);
		$allocationClasses = AllocationClass::model()->findAll($criteria);
		
		$shifts = Shift::model()->findAll();
		
		$this->render('schedule', array(
			'allocationClasses' => $allocationClasses,
			'shifts' => $shifts
		));
	}
	
	public function actionEmailConfirmation()
	{
		$this->render('email_confirmation');
	}

	public function loadModel($id)
	{
		$model = User::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}

	public function loadModelInformation($id)
	{
		$model = Information::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
}
