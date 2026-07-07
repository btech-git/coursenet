<?php

class AllocationRequestController extends CrudController
{
	public $layout = '/adminLayout/column2';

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
		$detail = $this->loadModelDetail($id);
		$model = $this->loadModel($detail->allocation_request_id);
		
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
	
	public function actionViewAfterCreate($id)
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
		
		$model = $this->instantiate(null);
		$model->generateCodeNumber(date('m'), date('y'));
		$model->header->date=date("Y/m/d");
		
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
				$this->redirect(array('viewAfterCreate', 'id' => $model->header->id));
		}

		$this->render('create', array(
			'model'=>$model,
			'user'=>$user,
			'userDataProvider' => $userDataProvider,
		));
	}

	public function actionUpdate($id)
	{
//		$model = $this->loadModel($id);
		
		$detail = $this->loadModelDetail($id);
		
		$model = $this->instantiate($detail->allocation_request_id);
		
		$user = Search::bind(new User('search'), isset($_GET['User']) ? $_GET['User'] : array());
		
		$criteria = new CDbCriteria;
		$criteria->compare('user_category_id', 3);
		$userDataProvider = new CActiveDataProvider('User', array(
			'criteria'=>$criteria,
		));
		
		$materialId = isset($_GET['material_id']) ? $_GET['material_id'] : '';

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
				$this->redirect(array('viewAfterCreate', 'id' => $model->header->id));
		}

		$this->render('update', array(
			'model'=>$model,
			'user'=>$user,
			'userDataProvider' => $userDataProvider,
			'materialId' => $materialId,
		));
	}

	public function actionDelete($id)
	{
		if (Yii::app()->request->isPostRequest)
		{
			//$this->loadModelDetail($id)->delete();
			
			$allocationRequestDetail = $this->loadModelDetail($id);
			
			$allocationClassRequest = AllocationClassRequest::model()->findByAttributes(array('allocation_request_detail_id' => $id));
			
			if(!$allocationClassRequest)
			{
				$allocationRequestDetail->is_inactive = 1;

				$allocationRequestDetail->save(Yii::app()->db);

				if (!isset($_GET['ajax']))
					$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
			}
			
			else
				Yii::app()->user->setFlash('message', 'Item cannot be deleted');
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
	
		$this->layout='/adminLayout/column1';
		
		$model = Search::bind(new AllocationRequestDetail('search'), isset($_GET['AllocationRequestDetail']) ? $_GET['AllocationRequestDetail'] : array( ));
//		$model->unsetAttributes();
//		if (isset($_GET['AllocationRequest']))
//			$model->attributes = $_GET['AllocationRequest'];
//		
//		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
//		$model->normalizeCnMonthBy($cnMonth);
		
		$dataProvider = $model->search();
		$dataProvider->criteria->with = array(
			'user:resetScope',
			'allocationRequest:resetScope',
		);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

		if ($startDate != '' || $endDate != '')
		{
			$startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
			$endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

			$dataProvider->criteria->addBetweenCondition('allocationRequest.date', $startDate, $endDate);
		}
		
	
		$dataProvider->sort = array(
               'defaultOrder'=>'t.id DESC',
        );
		
//		$dataProvider->criteria->compare('user.information_id', $model->user->information_id);
		$dataProvider->criteria->compare('user_id', $model->user_id);
//		$dataProvider->criteria->compare('allocationRequest.schedulePackageIdMain.material_id', $model->allocationRequest->schedulePackageIdMain->material_id);
//		$dataProvider->criteria->compare('allocationRequest.schedule_package_id_main', $model->allocationRequest->schedule_package_id_main);
//		$dataProvider->criteria->compare('allocationRequest.schedule_package_id_alternative', $model->allocationRequest->schedule_package_id_alternative);
		
		$this->render('admin', array(
			'model'=>$model,
			'dataProvider'=> $dataProvider,
//			'cnMonth' => strtoupper($cnMonth),
		));
	}
	
	public function actionListPaymentStatus()
	{
		$model = new AllocationRequestDetail('search');
		$model->unsetAttributes();
		if (isset($_GET['AllocationRequest']))
			$model->attributes = $_GET['AllocationRequest'];
		
		$this->render('listPayment', array(
			'model'=>$model,
			
		));
	}
	
	public function actionPay($id)
	{
		$model = $this->loadModelDetail($id);
		$model->is_paid = 1;
		
		if($model->save(Yii::app()->db))
			$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('listPaymentStatus'));
		
		$this->render('listPayment', array(
			'model'=>$model,
			
		));
	}
	
	public function actionConfirm($id)
	{
		$model = $this->loadModelDetail($id);
		$model->is_paid = 1;
		
		if($model->save(Yii::app()->db))
			$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		
	
	}
	
	public function loadModelDetail($id)
	{
		$model = AllocationRequestDetail::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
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
			$allocationRequest = new AllocationRequestComponent(new AllocationRequest(), array());
		else
		{
			$allocationRequestHeader = $this->loadModel($id);
			$allocationRequest = new AllocationRequestComponent($allocationRequestHeader, $allocationRequestHeader->allocationRequestDetails);
		}
		
		return $allocationRequest;
	}
	
	
	public function actionAjaxHtmlAddUser($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$model = $this->instantiate($id);

			$this->loadState($model);

			if (isset($_POST['UserId']))
				$model->addDetail($_POST['UserId']);

			$this->renderPartial('_detail', array(
				'model' => $model,
				'error' => false,
			));
		}
	}
	
	public function actionAjaxJsonRemaining($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$allocationRequest = $this->instantiate($id);

			$this->loadState($allocationRequest);
			
			if($allocationRequest->header->promotion!=null)
				$remaining = $allocationRequest->header->promotion->number_of_student - count($allocationRequest->details) ;
			else
				$remaining = 0;
			
			$object = array(
				'remaining' => $remaining
			);
			
			echo CJSON::encode($object);
		}
	}
	
	protected function loadState(&$model)
	{
		if (isset($_POST['AllocationRequest']))
		{
			$model->header->attributes = $_POST['AllocationRequest'];
		}
		if (isset($_POST['AllocationRequestDetail']))
		{
			foreach ($_POST['AllocationRequestDetail'] as $i => $item)
			{
				if (isset($model->details[$i]))
					$model->details[$i]->attributes = $item;
				else
				{
					$detail = new AllocationRequestDetail();
					$detail->attributes = $item;
					$model->details[] = $detail;
				}
			}
			if (count($_POST['AllocationRequestDetail']) < count($model->details))
				array_splice($model->details, $i + 1);
		}
		else
			$model->details = array();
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
	
	public function actionAjaxHtmlResetDetail($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $model = $this->instantiate($id);

            $this->loadState($model);

            $model->resetDetails();

            $this->renderPartial('_detail', array(
                'model' => $model,
            ));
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
