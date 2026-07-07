<?php

class AllocationController extends Controller
{
	public $layout = '/adminLayout/column1';
	
    public function filters()
    {
        return array(
//            'access',
        );
    }

    public function filterAccess($filterChain)
    {
       
    }
	
	public function actionRequest()
    {
		$schedulePackageShiftId = isset($_POST['SchedulePackageShiftId']) ? $_POST['SchedulePackageShiftId'] : '';
//		$materialId = isset($_POST['MaterialId']) ? $_POST['MaterialId'] : '';
		$allocationRequestDetailIds = isset($_POST['AllocationRequestDetailIds']) ? $_POST['AllocationRequestDetailIds'] : array();
		
//		$allocationRequestDetails = AllocationRequestDetail::model()
//		
//			->findAll(array(
//				'with' => array(
//					'allocationRequest'=>array(
//						'with'=>array('schedulePackageShiftIdMain' => array(
//							'with' => array('schedulePackage')
//						)),
//					),
//				),
//				'condition' => 'is_paid = 1 
//								AND schedulePackage.material_id = :material_id 
//								AND (allocationRequest.schedule_package_shift_id_main = :shift_package_id OR allocationRequest.schedule_package_shift_id_alternative = :shift_package_id)
//								AND t.id NOT IN (SELECT allocation_request_detail_id FROM tblcn_allocation_class_request)
//								',
//				'params' => array(
//							':shift_package_id' => $shiftPackageId, 
//							':material_id' => $materialId,
//							)
//				
//				));
		
		if (isset($_POST['AddNew']))
		{
			Yii::app()->session['SchedulePackageShiftId'] = $schedulePackageShiftId;
//			Yii::app()->session['MaterialId'] = $materialId;
			Yii::app()->session['AllocationRequestDetailIds'] = $allocationRequestDetailIds;
			
			$valid = $this->checkUserIdUnique($allocationRequestDetailIds);
			
			if (!empty($schedulePackageShiftId) && !empty($allocationRequestDetailIds) && $valid)
				$this->redirect(array('viewNew'));
		}
		
		if (isset($_POST['AddExisting']))
		{
			Yii::app()->session['SchedulePackageShiftId'] = $schedulePackageShiftId;
//			Yii::app()->session['MaterialId'] = $materialId;
			Yii::app()->session['AllocationRequestDetailIds'] = $allocationRequestDetailIds;
			
			$valid = $this->checkUserIdUnique($allocationRequestDetailIds);
						
			if (!empty($schedulePackageShiftId) && !empty($allocationRequestDetailIds) && $valid)
				$this->redirect(array('viewExisting'));
		}
		
		$this->render('request', array(
            'allocationRequestDetails' => array(),
			'schedulePackageShiftId' => $schedulePackageShiftId,
//			'materialId' => $materialId,
        ));
	}
	
	public function checkUserIdUnique($allocationRequestDetailIds)
	{
		$valid = true;
		$userIds = array();

		foreach ($allocationRequestDetailIds as $allocationRequestDetailId)
		{
			$exist = false;
			$allocationRequestDetail = AllocationRequestDetail::model()->findByPk($allocationRequestDetailId);
			
			foreach ($userIds as $userId)
			{
				if ($allocationRequestDetail->user_id === $userId)
				{
						$valid = false;
						$exist = true;
				}
			}
			
			if (!$exist)
				$userIds[] = $allocationRequestDetail->user_id;
		}
		
		return $valid;
	}
	
    public function actionCreate($date, $roomId, $shiftId)
    {
		$schedulePackageShiftId = isset(Yii::app()->session['SchedulePackageShiftId']) ? Yii::app()->session['SchedulePackageShiftId'] : '';
//		$materialId = isset(Yii::app()->session['MaterialId']) ? Yii::app()->session['MaterialId'] : ''; 
		$allocationRequestDetailIds = isset(Yii::app()->session['AllocationRequestDetailIds']) ? Yii::app()->session['AllocationRequestDetailIds'] : array();

		if (empty($schedulePackageShiftId) || empty($allocationRequestDetailIds))
			$this->redirect(array('request'));
		
		$schedulePackageShift = SchedulePackageShift::model()->findByPk($schedulePackageShiftId);
		
		if($schedulePackageShift->shift_id !== $shiftId)
			$this->redirect(array('viewCreate'));
		
		
        $allocation = $this->instantiate(null);
		$allocation->class->date_start = $date;
		$allocation->class->room_id = $roomId;
		
//		$schedulePackage = SchedulePackage::model()->findByAttributes(array('material_id'=>$materialId,'shift_package_id'=>$shiftPackageId));
		$allocation->class->schedule_package_shift_id = $schedulePackageShiftId;
//		$allocation->class->shift_package_id = $shiftPackageId;
//		$allocation->class->material_id = $materialId;
		
		foreach ($allocationRequestDetailIds as $allocationRequestDetailId)
		{
			  $allocation->addSchedule($allocationRequestDetailId);
		}
		
		$allocation->class->user_id_admin = 1; //Yii::app()->user->id;
		$allocation->generateCodeNumber($allocation->class->schedulePackageShift->schedulePackage->material_id, date('m'), date('y'));
		
//		$material_id = isset($_GET['AllocationClass']['material_id']) ? $_GET['AllocationClass']['material_id'] : '';
		
//		$allocationRequest = Search::bind(new AllocationRequestDetail('search'), isset($_GET['AllocationRequest']) ? $_GET['AllocationRequest'] : array());
//		$allocationRequestDataProvider = $allocationRequest->searchForAllocation();
//		$allocationRequestDataProvider->criteria->with = array('allocationRequest');
//		$allocationRequestDataProvider->criteria->addCondition('allocationRequest.material_id = :material_id');
//		$allocationRequestDataProvider->criteria->params[':material_id'] = $material_id;

        if (isset($_POST['Submit']))
        {
            $this->loadState($allocation);
			$allocation->generateCodeNumber($allocation->class->schedulePackageShift->schedulePackage->material_id, date('m'), date('y'));
			
            if ($allocation->save(Yii::app()->db))
			{
				Yii::app()->session->remove('SchedulePackageShiftId');
//				Yii::app()->session->remove('MaterialId');
				Yii::app()->session->remove('AllocationRequestDetailIds');
				$this->redirect(array('viewExisting'));
			}
          }

        $this->render('create', array(
            'allocation'=>$allocation,
//            'allocationRequest'=>$allocationRequest,
//			'allocationRequestDataProvider' => $allocationRequestDataProvider,
        ));
    }
	
    public function actionUpdate($id, $materialId, $shiftId)
    {
        $schedulePackageShiftId = isset(Yii::app()->session['SchedulePackageShiftId']) ? Yii::app()->session['SchedulePackageShiftId'] : '';
		$allocationRequestDetailIds = isset(Yii::app()->session['AllocationRequestDetailIds']) ? Yii::app()->session['AllocationRequestDetailIds'] : array();

		if (empty($schedulePackageShiftId) || empty($allocationRequestDetailIds))
			$this->redirect(array('request'));
		
		$schedulePackageShift = SchedulePackageShift::model()->findByPk($schedulePackageShiftId);
		$schedulePackage = SchedulePackage::model()->findByPk($schedulePackageShift->schedule_package_id);
		
		if($schedulePackage->material_id !== $materialId || $schedulePackageShift->shift_id !== $shiftId)
			$this->redirect(array('viewExisting'));
		
		$allocation = $this->instantiate($id);
		
		if($schedulePackage->is_monday !== $allocation->class->schedulePackageShift->schedulePackage->is_monday
			|| $schedulePackage->is_tuesday !== $allocation->class->schedulePackageShift->schedulePackage->is_tuesday 
			|| $schedulePackage->is_wednesday !== $allocation->class->schedulePackageShift->schedulePackage->is_wednesday 
			|| $schedulePackage->is_thursday !== $allocation->class->schedulePackageShift->schedulePackage->is_thursday 
			|| $schedulePackage->is_friday !== $allocation->class->schedulePackageShift->schedulePackage->is_friday 
			|| $schedulePackage->is_saturday !== $allocation->class->schedulePackageShift->schedulePackage->is_saturday 
			|| $schedulePackage->is_sunday !== $allocation->class->schedulePackageShift->schedulePackage->is_sunday 
		)
		
			$this->redirect(array('viewExisting'));
		
		
		
		foreach ($allocationRequestDetailIds as $allocationRequestDetailId)
		{
			$allocation->addScheduleExist($allocation->class->id, $allocationRequestDetailId);
		}

//		$material_id = isset($_GET['AllocationClass']['material_id']) ? $_GET['AllocationClass']['material_id'] : '';
		
//		$allocationRequest = Search::bind(new AllocationRequest('search'), isset($_GET['AllocationRequest']) ? $_GET['AllocationRequest'] : array());
//		$allocationRequestDataProvider = $allocationRequest->search();
//		$allocationRequestDataProvider->criteria->addCondition('t.material_id = :material_id');
//		$allocationRequestDataProvider->criteria->params[':material_id'] = $allocation->class->material_id;

        if (isset($_POST['Submit']))
        {
			$this->loadState($allocation);
			
			if ($allocation->save(Yii::app()->db))
			{
				Yii::app()->session->remove('SchedulePackageShiftId');
//				Yii::app()->session->remove('MaterialId');
				Yii::app()->session->remove('AllocationRequestDetailIds');
				$this->redirect(array('viewExisting'));
			}
        }

        $this->render('update', array(
            'allocation'=>$allocation,
//            'allocationRequest'=>$allocationRequest,
//			'allocationRequestDataProvider' => $allocationRequestDataProvider,
        ));
    }

	public function actionViewExisting()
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
		
		$this->render('viewExisting', array(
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
	
	public function actionViewNew()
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
		
		$this->render('viewNew', array(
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

    public function actionAdmin()
    {
        $allocation = Search::bind(new AllocationClass('search'), isset($_GET['AllocationClass']) ? $_GET['AllocationClass'] : array());
        
        $dataProvider = $allocation->search();

        $this->render('admin', array(
            'allocation'=>$allocation,
            'dataProvider'=>$dataProvider,
        ));
    }

    public function actionAjaxHtmlAddAllocationRequest($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $allocation = $this->instantiate($id);

            $this->loadState($allocation);

            if (isset($_POST['AllocationRequestId']))
                $allocation->addSchedule($_POST['AllocationRequestId']);

            $this->renderPartial('_detail', array(
                'allocation' => $allocation,
            ));
        }
    }

    public function actionAjaxHtmlRemoveAllocationSchedule($id, $index)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $allocation = $this->instantiate($id);

            $this->loadState($allocation);

            $allocation->removeAllocationScheduleAt($index);

            $this->renderPartial('_detail', array(
                'allocation' => $allocation,
            ));
        }
    }
	
	public function actionAjaxHtmlResetAllocationSchedules($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $allocation = $this->instantiate($id);

            $this->loadState($allocation);

            $allocation->resetAllocationSchedules();

            $this->renderPartial('_detail', array(
                'allocation' => $allocation,
            ));
        }
    }
	
	public function actionAjaxHtmlRequestDetails()
    {
        if (Yii::app()->request->isAjaxRequest)
        {
			$schedulePackageShiftId = isset($_POST['SchedulePackageShiftId']) ? $_POST['SchedulePackageShiftId'] : '';
			
			$allocationRequestDetails = AllocationRequestDetail::model()->with(array('allocationRequest'))->findAll(array(
				'condition' => '
					is_paid = 1
					AND (allocationRequest.schedule_package_shift_id_main = :schedule_package_shift_id OR allocationRequest.schedule_package_shift_id_alternative = :schedule_package_shift_id)
					AND t.id NOT IN (SELECT allocation_request_detail_id FROM tblcn_allocation_class_request)
				',
				'params' => array(':schedule_package_shift_id' => $schedulePackageShiftId),
			));

            $this->renderPartial('_detailRequest', array(
                'allocationRequestDetails' => $allocationRequestDetails,
            ));
        }
    }
	
	public function actionAjaxJsonRoomAllocationInfo($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$allocation = $this->instantiate($id);

			$this->loadState($allocation);
			
		//	$allocation->generateCodeNumber($allocation->class->schedulePackage->material_id, date('m'), date('y'));
		//	$codeNumber = CHtml::encode($allocation->class->getCodeNumberMaterial(AllocationClass::CN_CONSTANT));
			
			$maxCapacity = empty($allocation->class->room_id) ? 0 : $allocation->class->room->capacity;
			$allocated = count($allocation->class->allocationClassRequests);
			$toBeAllocated = count($allocation->schedules);

			$object = array(
				'allocated' => $allocated,
				'toBeAllocated' => $toBeAllocated,
				'remaining' => $maxCapacity - $allocated - $toBeAllocated,
//				'codeNumber'=>$codeNumber,
			);
			
			echo CJSON::encode($object);
		}
	}
	
	public function actionAjaxJsonScheduleOption()
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$materialId = isset($_POST['MaterialId']) ? $_POST['MaterialId'] : '';

			$schedulePackageList = SchedulePackage::model()->findAll(array(
				'condition' => 'material_id = :material_id',
				'params' => array(':material_id' => $materialId),
			));
			
			$schedulePackageHtmlOptions = array('empty' => '-- Pilih Paket Jadwal --');
			$schedulePackageShiftHtmlOptions = array('empty' => '-- Pilih Waktu --');
			
			$object = array(
				'schedule_package_option' => CHtml::listOptions('', CHtml::listData($schedulePackageList, 'id', 'schedulePackageDescription'), $schedulePackageHtmlOptions),
				'schedule_package_shift_option' => CHtml::listOptions('', array(), $schedulePackageShiftHtmlOptions),
				'allocation_request_detail_view' => $this->renderPartial('_detailRequest', array('allocationRequestDetails' => array()), true),
			);
			
			echo CJSON::encode($object);
		}
	}
	
	public function actionAjaxJsonSchedulePackageShiftOption()
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$schedulePackageId = isset($_POST['SchedulePackageId']) ? $_POST['SchedulePackageId'] : '';

			$schedulePackageShiftList = SchedulePackageShift::model()->findAllByAttributes(array('schedule_package_id' => $schedulePackageId));
			
			$schedulePackageShiftHtmlOptions = array('empty' => '-- Pilih Waktu --');
			
			$object = array(
				'schedule_package_shift_option' => CHtml::listOptions('', CHtml::listData($schedulePackageShiftList, 'id', 'schedulePackageShiftDetail'), $schedulePackageShiftHtmlOptions),
				'allocation_request_detail_view' => $this->renderPartial('_detailRequest', array('allocationRequestDetails' => array()), true),
			);
			
			echo CJSON::encode($object);
		}
	}

    public function instantiate($id)
    {
        if (empty($id))
            $allocation = new Allocation(new AllocationClass(), array());
        else
        {
            $allocationClass = $this->loadModel($id);
            $allocation = new Allocation($allocationClass, array());
        }

        return $allocation;
    }
	
    public function loadModel($id)
    {
        $model = AllocationClass::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }
	
    public function loadState($allocation)
    {
        if (isset($_POST['AllocationClass']))
        {
            $allocation->class->attributes = $_POST['AllocationClass'];
        }
//        if (isset($_POST['AllocationSchedule']))
//        {
//            foreach ($_POST['AllocationSchedule'] as $i => $item)
//            {
//                if (isset($allocation->schedules[$i]))
//                    $allocation->schedules[$i]->attributes = $item;
//                else
//                {
//                    $detail = new AllocationSchedule();
//                    $detail->attributes = $item;
//                    $allocation->schedules[] = $detail;
//                }
//            }
//        if (count($_POST['AllocationSchedule']) < count($allocation->schedules))
//            array_splice($allocation->schedules, $i + 1);
//        }
//        else
//            $allocation->schedules = array();
		
		
		 if (isset($_POST['AllocationClassRequest']))
        {
            foreach ($_POST['AllocationClassRequest'] as $i => $item)
            {
                if (isset($allocation->schedules[$i]))
                    $allocation->schedules[$i]->attributes = $item;
                else
                {
                    $detail = new AllocationClassRequest();
                    $detail->attributes = $item;
                    $allocation->schedules[] = $detail;
                }
            }
        if (count($_POST['AllocationClassRequest']) < count($allocation->schedules))
            array_splice($allocation->schedules, $i + 1);
        }
        else
            $allocation->schedules = array();
    }
}
