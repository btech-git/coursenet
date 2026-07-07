<?php

class AllocationRequestController extends CrudController
{
	
	public $layout = '/layout/publicMain';
	public function filters()
	{
		return array(
//			'accessControl',
		);
	}

	public function accessRules()
	{
		return array(
			array('allow',
				'actions'=>array('index', 'view'),
				'users'=>array('*'),
			),
			array('allow',
				'actions'=>array('create', 'update'),
				'users'=>array('@'),
			),
			array('allow',
				'actions'=>array('admin', 'delete'),
				'users'=>array('admin'),
			),
			array('deny',
				'users'=>array('*'),
			),
		);
	}

	public function actionView($id)
	{
		$model = $this->loadModel($id);
		
		$criteria = new CDbCriteria;
		$criteria->compare('allocation_request_id', $model->id);
		$detailsDataProvider = new CActiveDataProvider('AllocationRequestDetail', array(
			'criteria'=>$criteria,
		));
		
//		$this->render('view', array(
//			'model'=>$this->loadModel($id),
//		));
		
		$this->render('view', array(
			'model' => $model,
			'detailsDataProvider' => $detailsDataProvider,
		));
	}

	public function actionCreate()
	{
//		$model = new AllocationRequest;
		
		$studentAddition = array();
		
		$userActive = User::model()->findByPk(Yii::app()->user->id);
		
		$model = $this->instantiate(null);
		$model->generateCodeNumber(date('m'), date('y'));
		$model->header->date=date("Y/m/d");
		
		$model->userId = Yii::app()->user->id;
		
		$user = Search::bind(new User('search'), isset($_GET['User']) ? $_GET['User'] : array());
		
		$criteria = new CDbCriteria;
		$criteria->compare('user_category_id', 3);
		$userDataProvider = new CActiveDataProvider('User', array(
			'criteria'=>$criteria,
		));

//		if (isset($_POST['AllocationRequest']))
//		{
//			$model->attributes = $_POST['AllocationRequest'];
//			if ($model->save())
//				$this->redirect(array('view', 'id'=>$model->id));
//		}
		
		if (isset($_POST['Submit']))
		{
			$this->loadState($model);
			if ($model->save(Yii::app()->db))
				$this->redirect(array('success'));
		}

		$this->render('create', array(
			'model'=>$model,
			'user'=>$user,
			'userDataProvider' => $userDataProvider,
			'userActive' =>$userActive,
			'studentAddition' => $studentAddition,
		));
	}
	
	public function actionSuccess()
	{
		
		$this->render('success');
	}

	public function actionUpdate($id)
	{
//		$model = $this->loadModel($id);
		
		$model = $this->instantiate($id);
		
		$user = Search::bind(new User('search'), isset($_GET['User']) ? $_GET['User'] : array());
		
		$criteria = new CDbCriteria;
		$criteria->compare('user_category_id', 3);
		$userDataProvider = new CActiveDataProvider('User', array(
			'criteria'=>$criteria,
		));

//		if (isset($_POST['AllocationRequest']))
//		{
//			$model->attributes = $_POST['AllocationRequest'];
//			if ($model->save())
//				$this->redirect(array('view', 'id'=>$model->id));
//		}
		
		if (isset($_POST['Submit']))
		{
			$this->loadState($model);
			if ($model->save(Yii::app()->db))
				$this->redirect(array('view', 'id' => $model->header->id));
		}

		$this->render('update', array(
			'model'=>$model,
			'user'=>$user,
			'userDataProvider' => $userDataProvider,
		));
	}

	public function actionDelete($id)
	{
		if (Yii::app()->request->isPostRequest)
		{
			$this->loadModel($id)->delete();

			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}

	public function actionIndex()
	{
		$dataProvider = new CActiveDataProvider('AllocationRequest');
		$this->render('index', array(
			'dataProvider'=>$dataProvider,
		));
	}

	public function actionAdmin()
	{
		$model = new AllocationRequest('search');
		$model->unsetAttributes();
		if (isset($_GET['AllocationRequest']))
			$model->attributes = $_GET['AllocationRequest'];
		
		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
		$model->normalizeCnMonthBy($cnMonth);

		$this->render('admin', array(
			'model'=>$model,
			'cnMonth' => strtoupper($cnMonth),
		));
	}

	public function loadModel($id)
	{
		$model = AllocationRequest::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
	
	
	public function instantiate($id)
	{
		if (empty($id))
			$allocationRequest = new AllocationRequestComponentPublic(new AllocationRequest(), array());

		return $allocationRequest;
	}

	protected function loadState(&$model)
	{
		if (isset($_POST['AllocationRequest']))
		{
			$model->header->attributes = $_POST['AllocationRequest'];
		}
//		if (isset($_POST['Email']))
//		{
//			foreach ($_POST['Email'] as $i => $item)
//			{
//				$model->emails[] = array($item, '');
//			}
//		}
//		else
//			$model->emails = array();
	}
	
	public function actionAjaxHtmlRemoveDetail($index, $id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$model= $this->instantiate($id);
			
			$this->loadState($model);

			$model->removeDetailAt($index);

			$this->renderPartial('_detail', array(
				'model' => $model,
			));
		}
	}
	
	public function actionAjaxAddDetail($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$model = $this->instantiate($id);

			$this->loadState($model);
			
			$model->emails[] = array('', '', '');

			$this->renderPartial('_detail', array(
				'model' => $model,
				
			));
		}
	}
	
	public function actionAjaxAddDetails($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$promotionID = $_POST['AllocationRequest']['promotion_id'];
			$promotion = Promotion::model()->findByPk($promotionID);
			
			$model = $this->instantiate($id);

			$this->loadState($model);
			
			if($promotion!=null)
			{
			
				for($i=0 ; $i < $promotion->number_of_student-1; $i++ ){

					$model->emails[] = array('', '', '');
				}
				$this->renderPartial('_detail', array(
					'model' => $model,
				
				));
			}
		}
	}
	
	public function actionSelectSchedulePackage()
	{
		 $schedulePackageId = $_POST['schedule_package_id'];
		
		 $list = SchedulePackageShift::model()->findAll('schedule_package_id = :schedule_package_id', array(':schedule_package_id' => $schedulePackageId));
		 $list = CHtml::listData($list, 'id', 'schedulePackageShiftDetail');
		 echo CHtml::tag('option',array('value'=>''),'-- Pilih Jadwal --', true);
		 
		 foreach($list as $value=>$name){
		   echo CHtml::tag('option',array('value'=>$value),CHtml::encode($name), true);
		 }
	}
	
	public function actionSelectShiftMain()
	{
		 $schedulePackageShiftIdMain = $_POST['AllocationRequest']['schedule_package_shift_id_main'];
		 $schedulePackageId = $_POST['schedule_package_id'];
		  
		 $list = SchedulePackageShift::model()->findAll('id != :schedulePackageShiftMainID AND schedule_package_id = :schedule_package_id', array(':schedulePackageShiftMainID' => $schedulePackageShiftIdMain, ':schedule_package_id' => $schedulePackageId));
		 $list = CHtml::listData($list, 'id', 'schedulePackageShiftDetail');
		 echo CHtml::tag('option',array('value'=>''),'-- Pilih Jadwal --', true);
		 
		 foreach($list as $value=>$name){
		   echo CHtml::tag('option',array('value'=>$value),CHtml::encode($name), true);
		 }
	}
	
	public function actionSelectMaterial()
	{
		 $materialId = $_POST['material_id'];

		 $list = SchedulePackage::model()->findAll(
			 array(
				 'condition' => 'material_id = :material_id',
				 'params' => array(':material_id' => $materialId)
			 ));
		 $list = CHtml::listData($list,'id','schedulePackageDescription');

		 echo CHtml::tag('option',array('value'=>''),'-- Pilih Paket Jadwal --', true);

		 foreach($list as $value=>$name){
		   echo CHtml::tag('option',array('value'=>$value),CHtml::encode($name), true);
		 }
	}
}
