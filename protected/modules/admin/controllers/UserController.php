<?php

class UserController extends Controller
{
	/**
	 * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
	 * using two-column layout. See 'protected/views/layouts/column2.php'.
	 */
	public $layout = '/adminLayout/column2';

	/**
	 * @return array action filters
	 */
	public function filters()
	{
		return array(
			//'accessControl', // perform access control for CRUD operations
			//'postOnly + delete', // we only allow deletion via POST request
		);
	}

	/**
	 * Specifies the access control rules.
	 * This method is used by the 'accessControl' filter.
	 * @return array access control rules
	 */
	public function accessRules()
	{
		return array(
			array('allow',  // allow all users to perform 'index' and 'view' actions
				'actions'=>array('index','view'),
				'users'=>array('*'),
			),
			array('allow', // allow authenticated user to perform 'create' and 'update' actions
				'actions'=>array('create','update'),
				'users'=>array('@'),
			),
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions'=>array('admin','delete'),
				'users'=>array('admin'),
			),
			array('deny',  // deny all users
				'users'=>array('*'),
			),
		);
	}

	/**
	 * Displays a particular model.
	 * @param integer $id the ID of the model to be displayed
	 */
	public function actionView($id)
	{
		$model = $this->loadModel($id);
		
		if($model->user_category_id==3)
		{
			$this->render('view_student',array(
				'model'=>$model,
			));
		}
		else if ($model->user_category_id==2)
		{
			$this->render('view_instructor',array(
				'model'=>$model,
			));
		}
		else 
		{
			$this->render('view',array(
				'model'=>$model,
			));
		}
		
		
	}


	public function actionCreate()
	{
		$model = new User;
		$information = new Information;
		
		$model->workdaysList = array(
			1 => array(0, 0, 0, 0, 0, 0, 0),
			2 => array(0, 0, 0, 0, 0, 0, 0),
			3 => array(0, 0, 0, 0, 0, 0, 0),
			4 => array(0, 0, 0, 0, 0, 0, 0),
			5 => array(0, 0, 0, 0, 0, 0, 0),
			6 => array(0, 0, 0, 0, 0, 0, 0),
		);

		if (isset($_POST['User'], $_POST['Information']))
		{
			$model->attributes = $_POST['User'];
			$information->attributes = $_POST['Information'];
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
					$valid = $model->save() && $valid;

					if ($valid)
					{
						if ((int)$model->user_category_id === 2 )
						{
							foreach ($model->workdaysList as $shiftId => $workdays)
							{
								$userShiftWorkday = new UserShiftWorkday();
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
								if ($model->materialIds !== '')
								{
									$userMaterials = array();
									foreach ($model->materialIds as $materialId)
									{
										$userMaterial = new UserMaterial();
										$userMaterial->user_id = $model->id;
										$userMaterial->material_id = $materialId;

										$userMaterials[] = $userMaterial;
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
					$this->redirect(array('view', 'id'=>$model->id));
				}
				else
					$dbTransaction->rollback();
			}
			catch (Exception $e)
			{
				$dbTransaction->rollback();
			}
		}
	
		$this->render('create',array(
			'model'=>$model,
			'information' => $information,
		));
	}

	/**
	 * Updates a particular model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id the ID of the model to be updated
	 */
	public function actionUpdate($id)
	{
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
					$valid = $model->save() && $valid;
					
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
					$this->redirect(array('view', 'id'=>$model->id));
				}
				else
					$dbTransaction->rollback();
			}
			catch (Exception $e)
			{
				$dbTransaction->rollback();
			}
			

		}

		$this->render('update',array(
			'model'=>$model,
			'information' => $information,
			
		));
	}

	public function actionDelete($id)
	{
		$this->loadModel($id)->delete();

		// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
		if(!isset($_GET['ajax']))
			$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
	}

	public function actionIndex()
	{
		$dataProvider=new CActiveDataProvider('User');
		$this->render('index',array(
			'dataProvider'=>$dataProvider,
		));
	}


	public function actionAdmin()
	{
		$model=new User('search');
		$model->unsetAttributes();  // clear any default values
		if(isset($_GET['User']))
			$model->attributes=$_GET['User'];
		
		$categoryId = (isset($_GET['CategoryId'])) ? $_GET['CategoryId'] : '';
		
		$dataProvider = $model->search();
		$dataProvider->criteria->with = array(
			'userCategory:resetScope',
		);
		
		$dataProvider->criteria->compare('user_category_id', $categoryId);
		

		$this->render('admin',array(
			'model' => $model,
			'dataProvider' => $dataProvider, 
			'categoryId' => $categoryId,
		));
	}

	
	public function loadModel($id)
	{
		$model=User::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}
	
	public function loadModelInformation($id)
	{
		$model=  Information::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param User $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='user-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
	
	
}
