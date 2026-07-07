<?php
class ClassAttendanceController extends Controller{
	
	public $layout = '/adminLayout/column1';
	
	public function loadModel($id){
		$model = ClassAttendanceHeader::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}
	
	public function loadState(&$model){
		if (isset($_POST['ClassAttendanceHeader']))
			$model->header->attributes = $_POST['ClassAttendanceHeader'];
		
		if (isset($_POST['ClassAttendanceDetail']))
		{
			foreach ($_POST['ClassAttendanceDetail'] as $i => $detail)
			{
				if (isset($model->details[$i]))
					$model->details[$i]->attributes = $detail;
				else
				{
					$classAttendanceDetail = new ClassAttendanceDetail();
					$classAttendanceDetail->attributes = $detail;
					$model->details[] = $classAttendanceDetail;
				}
			}
			if (count($_POST['ClassAttendanceDetail']) < count($model->details))
				array_splice($model->details, $i + 1);
		}
		else
			$model->details = array();
	}
	
	public function instantiate($id){
		if ($id == null)
			$model = new ClassAttendanceComponent(new ClassAttendanceHeader(), array());		
		else
		{
			$classAttendanceHeader = $this->loadModel($id);
			$model = new ClassAttendanceComponent($classAttendanceHeader, $classAttendanceHeader->classAttendanceDetails);
		}
		
		return $model;
	}
	
	
	public function actionCreate($classDateId, $classDate){
		$model = $this->instantiate(null);
		
		$allocationClassDate = AllocationClassDate::model()->findByPk($classDateId);
		$allocationClassCurrent = AllocationClass::model()->findByPk($allocationClassDate->allocation_class_id);
	//	$allocationSchedulesCurrent = AllocationSchedule::model()->findAllByAttributes( array('allocation_class_id'=>$allocationClassCurrent->id));
		
		$allocationClassRequestsCurrent = AllocationClassRequest::model()->findAllByAttributes( array('allocation_class_id'=>$allocationClassCurrent->id));
		
		$model->header->allocation_class_date_id = $classDateId;
		$model->header->date = $classDate;
		$model->header->room_id = $allocationClassCurrent->room_id;
		$model->header->user_id_instructor = $allocationClassCurrent->user_id_instructor;
		
//		foreach($allocationSchedulesCurrent as $allocationScheduleCurrent)
//		{
//			$model->addDetail($allocationScheduleCurrent->id);
//		}
		
		foreach($allocationClassRequestsCurrent as $allocationClassRequestCurrent)
		{
			$model->addDetail($allocationClassRequestCurrent->id);
		}
	
		$model->generateCodeNumber(date('m'), date('y'));
		
		$allocationClass = Search::bind(new AllocationClass('search'), (isset($_GET['AllocationClass']) ? $_GET['AllocationClass'] : ''));
		$allocationClassDataProvider = $allocationClass->search();
		
//		$allocationSchedule = Search::bind(new AllocationSchedule('search'), (isset($_GET['AllocationSchedule']) ? $_GET['AllocationSchedule'] : ''));
//		$allocationScheduleDataProvider = $allocationSchedule->searchForAttendance($allocationClassCurrent->id);
		
		$allocationClassRequest = Search::bind(new AllocationClassRequest('search'), (isset($_GET['AllocationClassRequest']) ? $_GET['AllocationClassRequest'] : ''));
		$allocationClassRequestDataProvider = $allocationClassRequest->searchForAttendance($allocationClassCurrent->id);
		
		if (isset($_POST['Submit']))
		{
			$this->loadState($model);
			if ($model->save(Yii::app()->db))
				$this->redirect(array('view'));
		}
		
		$this->render('create', array(
			'model' => $model,
			'allocationClass' => $allocationClass,
			'allocationClassDataProvider' => $allocationClassDataProvider,
			'allocationClassRequest' => $allocationClassRequest,
			'allocationClassRequestDataProvider' => $allocationClassRequestDataProvider
		));
	}
	
	public function actionView()
    {
		$rooms = Room::model()->findAll();
		$shifts = Shift::model()->findAll();
		
		$monthNow = date('m');
		$yearNow = date('Y');
		$monthList = array('01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember');
		$yearList =  array_combine(range($yearNow - 1, $yearNow + 1), range($yearNow - 1, $yearNow + 1));
		
		$month = isset($_GET['Month']) ? $_GET['Month'] : $monthNow;
		$year = isset($_GET['Year']) ? $_GET['Year'] : $yearNow;
		$page = isset($_GET['Page']) ? $_GET['Page'] : 0;
		
		$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
		
		$firstDateInMonth = "{$year}-{$month}-01";
		$lastDateInMonth = "{$year}-{$month}-{$daysInMonth}";
		
		$dateMin = date('N', strtotime($firstDateInMonth)) - 1;
		$datePlus = 7 - date('N', strtotime($lastDateInMonth));
		
		$lastPage = ceil(($daysInMonth + $dateMin) / 7) - 1;
		$page = ($page < 0) ? 0 : $page;
		$page = ($page > $lastPage) ? $lastPage : $page;
		
		$firstDate = date('Y-m-d', strtotime("-{$dateMin} days", strtotime($firstDateInMonth)));
		$lastDate = date('Y-m-d', strtotime("+{$datePlus} days", strtotime($lastDateInMonth)));
		$currentDatePlus = 7 * $page;
		$currentDate = date('Y-m-d', strtotime("+{$currentDatePlus} days", strtotime($firstDate)));
		
		$dates = array(1 => $currentDate);
		for ($i = 1; $i <= 6; $i++) 
		{
			$date = date('Y-m-d', strtotime("+{$i} days", strtotime($currentDate)));
			$dates[] = $date;
		}
		
		$allocationClassDates = AllocationClassDate::model()->findAll("class_date IN ('" . implode("','", $dates) . "')");
		
		$this->render('view', array(
			'monthList' => $monthList,
			'yearList' => $yearList,
			'month' => $month,
			'year' => $year,
			'page' => $page,
			'rooms' => $rooms,
			'shifts' => $shifts,
			'firstDateInMonth' => $firstDateInMonth,
			'lastDateInMonth' => $lastDateInMonth,
			'lastPage' => $lastPage,
			'dates' => $dates,
			'allocationClassDates' => $allocationClassDates,
		));
	}
	
	
	
	
//	public function actionView($id)	{
//		$model = $this->loadModel($id);
//		
//		$criteria = new CDbCriteria;
//		$criteria->compare('class_attendance_header_id', $model->id);
//		$detailsDataProvider = new CActiveDataProvider('ClassAttendanceDetail', array(
//			'criteria' => $criteria,
//		));
//		
//		$this->render('view', array(
//			'model' => $model,
//			'detailsDataProvider' => $detailsDataProvider,
//		));
//	}
	
	public function actionUpdate($id){
		$model = $this->instantiate($id);
		
		
		$allocationClassDate = AllocationClassDate::model()->findByPk($model->header->allocation_class_date_id);
		$allocationClassCurrent = AllocationClass::model()->findByPk($allocationClassDate->allocation_class_id);
		
		$allocationClass = Search::bind(new AllocationClass('search'), (isset($_GET['AllocationClass']) ? $_GET['AllocationClass'] : ''));
		$allocationClassDataProvider = $allocationClass->search();
		
//		$allocationSchedule = Search::bind(new AllocationSchedule('search'), (isset($_GET['AllocationSchedule']) ? $_GET['AllocationSchedule'] : ''));
//		$allocationScheduleDataProvider = $allocationSchedule->searchForAttendance($allocationClassCurrent->id);
		
		$allocationClassRequest = Search::bind(new AllocationClassRequest('search'), (isset($_GET['AllocationClassRequest']) ? $_GET['AllocationClassRequest'] : ''));
		$allocationClassRequestDataProvider = $allocationClassRequest->searchForAttendance($allocationClassCurrent->id);
		
		if (isset($_POST['Submit']))
		{
			$this->loadState($model);
			if ($model->save(Yii::app()->db))
				$this->redirect(array('view'));
		}
		
		$this->render('update', array(
			'model' => $model,
			'allocationClass' => $allocationClass,
			'allocationClassDataProvider' => $allocationClassDataProvider,
			'allocationClassRequest' => $allocationClassRequest,
			'allocationClassRequestDataProvider' => $allocationClassRequestDataProvider
		));
	}
	
	public function actionAdmin(){
		$model = Search::bind(new ClassAttendanceHeader('search'), isset($_GET['ClassAttendanceHeader']) ? $_GET['ClassAttendanceHeader'] : array( ));

		$dataProvider = $model->search();

		$this->render('admin', array(
			'model' => $model,
			'dataProvider' => $dataProvider,
		));
	}
	
	public function actionDelete($id)
	{
		if (Yii::app()->request->isPostRequest)
		{
			$model = $this->loadModel($id);
			
			foreach ($model->classAttendanceDetails as $detail)
			{
				$detail->delete();
			}
			
			$model->delete();
			
			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}
	
	public function actionAjaxJsonAllocationClass($id)
	{
		if (Yii::app()->request->isAjaxRequest){
			$model = $this->instantiate($id);
			$this->loadState($model);

			$allocationClass = AllocationClass::model()->findByPk($model->header->allocation_class_date_id);

			$object = array(
				'allocationClassMaterialName' => CHtml::encode(CHtml::value($allocationClass, 'material.name')),
				'allocationClassShiftName' => CHtml::encode(CHtml::value($allocationClass, 'shiftPackage.shift.name')),
				'allocationClassShiftDescription' => CHtml::encode(CHtml::value($allocationClass, 'shiftPackage.shift.description'))
			);

			echo CJSON::encode($object);
		}
	}
	
	public function actionAjaxHtmlAddDetail($id)
	{
		if (Yii::app()->request->isAjaxRequest){
			$model = $this->instantiate($id);
			$this->loadState($model);
			
			$model->addDetail($_POST['AllocationClassRequestId']);
			
			$this->renderPartial('_detail', array(
				'model' => $model
			));
		}
	}
	
	public function actionAjaxHtmlRemoveDetail($id, $index)
	{
		if (Yii::app()->request->isAjaxRequest){
			$model = $this->instantiate($id);
			$this->loadState($model);
			
			array_splice($model->details, $index, 1);
			
			$this->renderPartial('_detail', array(
				'model' => $model
			));
		}
	}
}
