<?php

class SchedulePackageController extends CrudController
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
		$this->render('view', array(
			'model'=>$this->loadModel($id),
		));
	}

	public function actionCreate()
	{
		$model = $this->instantiate(null);
//		$model->schedulePackage->generateCodeNumber(date('m'), date('y'));

		if (isset($_POST['Submit']))
		{
			$this->loadState($model);
			if ($model->save(Yii::app()->db))
			{
				$this->redirect(array('view', 'id'=>$model->schedulePackage->id));
			}	
		}

		$this->render('create', array(
			'model'=>$model,
			
		));
	}

	public function actionUpdate($id)
	{
		$model = $this->instantiate($id);

		if (isset($_POST['Submit']))
		{
			$this->loadState($model);
			
			if ($model->save(Yii::app()->db))
				$this->redirect(array('view', 'id'=>$model->schedulePackage->id));
		}

		$this->render('update', array(
			'model'=>$model,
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
		$dataProvider = new CActiveDataProvider('SchedulePackage');
		$this->render('index', array(
			'dataProvider'=>$dataProvider,
		));
	}

	public function actionAdmin()
	{
		$model = new SchedulePackage('search');
		$model->unsetAttributes();
		if (isset($_GET['SchedulePackage']))
			$model->attributes = $_GET['SchedulePackage'];

//		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
//		$model->normalizeCnMonthBy($cnMonth);
		
		$this->render('admin', array(
			'model'=>$model,
//			'cnMonth' => strtoupper($cnMonth),
		));
	}

	public function loadModel($id)
	{
		$model = SchedulePackage::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
	
	public function loadModelSchedulePackageShift($id)
	{
		$model = SchedulePackageShift::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
	
	public function instantiate($id)
	{
		$shifts = Shift::model()->findAll();
			
		$schedulePackageShifts = array();
		
		if (empty($id))
		{
			foreach ($shifts as $shift)
			{
				$schedulePackageShift = new SchedulePackageShift();
				$schedulePackageShifts[] = $schedulePackageShift;
			}
			$model = new SchedulePackageComponent(new SchedulePackage(), array(), $schedulePackageShifts);
		}
		else
		{
			$schedulePackage = $this->loadModel($id);
			
			$shiftIds = array();
			foreach ($schedulePackage->schedulePackageShifts as $schedulePackageShift)
			{
				$shiftIds[] = $schedulePackageShift->shift_id;
			}
			foreach ($shifts as $shift)
			{
				$schedulePackageShift = new SchedulePackageShift();
				if (array_search($shift->id, $shiftIds) !== false)
					$schedulePackageShift->shift_id = $shift->id;
				$schedulePackageShifts[] = $schedulePackageShift;
			}
//			foreach ($schedulePackage->schedulePackageShifts as $i => $schedulePackageShift)
//				$schedulePackageShifts[$schedulePackageShift->shift_id - 1]->shift_id = $shifts[$schedulePackageShift->shift_id - 1]->id;
			
			$model = new SchedulePackageComponent($schedulePackage, $schedulePackage->schedulePackageSubjects, $schedulePackageShifts);
		}
		
		return $model;
	}
	
	public function loadState($model)
	{		
		if (isset($_POST['SchedulePackage']))											//assign Product header attributes
			$model->schedulePackage->attributes = $_POST['SchedulePackage'];
		
		if (isset($_POST['SchedulePackageShift']))											//assign Product header attributes
		{
			$model->shifts = array();
			
			foreach ($_POST['SchedulePackageShift'] as $i => $item)
			{
				$shift = new SchedulePackageShift();
				$shift->attributes = $item;
				$model->shifts[] = $shift;
			}
		}
		
		if (isset($_POST['SchedulePackageSubject']))										//assign ProductColor atttributes
        {
            foreach ($_POST['SchedulePackageSubject'] as $i => $item)
            {
                if (isset($model->subjects[$i]))
                    $model->subjects[$i]->attributes = $item;
                else
                {
                    $subject = new SchedulePackageSubject();
                    $subject->attributes = $item;
                    $model->subjects[] = $subject;
                }
            }
            if (count($_POST['SchedulePackageSubject']) < count($model->subjects))
                array_splice($model->subjects, $i + 1);
        }
		else
			  $model->subjects = array();
		

	}
	
	public function actionAjaxAddDetail($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$model = $this->instantiate($id);
			$this->loadState($model);
			
			if((ceil($model->schedulePackage->material->course_length /$model->schedulePackage->shift_length)  - count($model->subjects)) > 0 )
			{
				$schedulePackageSubject = new SchedulePackageSubject();

				$model->subjects[] = $schedulePackageSubject;
			}
			
			$this->renderPartial('_detail_subject', array(
				'model' => $model
			));
		}
	}
	
	public function actionSelectMaterial()
	{
		 $materialId = $_POST['SchedulePackage']['material_id'];

		 $list = ShiftPackage::model()->findAll('id NOT IN (SELECT shift_package_id FROM tblcn_schedule_package WHERE material_id = :material_id)', array(':material_id' => $materialId));
		 $list = CHtml::listData($list,'id','shiftDetail');

		 echo CHtml::tag('option',array('value'=>''),'-- Pilih Waktu --', true);

		 foreach($list as $value=>$name){
		   echo CHtml::tag('option',array('value'=>$value),CHtml::encode($name), true);
		 }
	}
	
	public function actionAjaxHtmlRemoveDetail($id, $index)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$model = $this->instantiate($id);
			
			$this->loadState($model);

			array_splice($model->subjects, $index, 1);

			$this->renderPartial('_detail_subject', array(
				'model' => $model,
			));
		}
	}
	
	public function actionAjaxJsonRemaining($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$model = $this->instantiate($id);

			$this->loadState($model);
			
			if($model->schedulePackage->material!=null)
			{
				//$remaining = $allocationRequest->header->promotion->number_of_student - count($allocationRequest->details) ;
				$remaining = ceil($model->schedulePackage->material->course_length /$model->schedulePackage->shift_length) ;
				$courseLength = $model->schedulePackage->material->course_length;
			}
			else
			{
				$remaining = 0;
				$courseLength = 0;
			}
			$object = array(
				'remaining' => $remaining,
				'courseLength' => $courseLength
			);
			
			echo CJSON::encode($object);
		}
	}
	
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='material-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
}
