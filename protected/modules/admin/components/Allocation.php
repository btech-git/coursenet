<?php

class Allocation extends CComponent
{
	public $class;
	public $schedules;

	public function __construct($class, array $schedules)
	{
		$this->class = $class;
		$this->schedules = $schedules;
	}
	
	public function generateCodeNumber($materialId, $currentMonth, $currentYear)
	{
		$allocationClass = AllocationClass::model()->find(array(
			'order' => 'id DESC',
//			'condition' => 'material_id = :material_id',
//			'params' => array(':material_id' => $materialId),
		));
		
		if ($allocationClass !== null)
			//$this->class->setCodeNumberMaterial($allocationClass->cn_ordinal, $allocationClass->cn_month, $allocationClass->cn_year, $allocationClass->material_id);
			$this->class->setCodeNumber($allocationClass->cn_ordinal, $allocationClass->cn_month, $allocationClass->cn_year);
		$this->class->setCodeNumberByNext($currentMonth, $currentYear);
	}
	
	public function addSchedule($allocationRequestDetailId)
	{
		$allocationRequestDetail = AllocationRequestDetail::model()->findByPk($allocationRequestDetailId);

		if ($allocationRequestDetail !== null)
		{
			$exist = false;
			foreach ($this->schedules as $i => $schedule)
			{
				if ($allocationRequestDetail->id === $schedule->allocation_request_detail_id)
				{
					$exist = true;
					break;
				}
			}

			if (!$exist)
			{
//				if (!empty($this->class->room_id) && count($this->schedules) < $this->class->room->capacity - count($this->class->allocationSchedules))
//				{
//					$allocationSchedule = new AllocationSchedule();
//					$allocationSchedule->allocation_request_detail_id = $allocationRequestDetail->id;
//					$allocationSchedule->allocation_class_id = $this->class->room_id;
//					$this->schedules[] = $allocationSchedule;
					
					$allocationClassRequest = new AllocationClassRequest();
					$allocationClassRequest->allocation_request_detail_id = $allocationRequestDetail->id;
					$allocationClassRequest->allocation_class_id = $this->class->room_id;
					$this->schedules[] = $allocationClassRequest;
//				}
					
			}
		}
	}
	
	public function addScheduleExist($allocationClassId, $allocationRequestDetailId)
	{
//		$allocationSchedules = AllocationSchedule::model()->findAllByAttributes(array(
//			'allocation_class_id' => $allocationClassId,
//		));
		
		$allocationClassRequests = AllocationClassRequest::model()->findAllByAttributes(array(
			'allocation_class_id' => $allocationClassId,
		));
		
		$userId = AllocationRequestDetail::model()->findByPk($allocationRequestDetailId)->user_id;

//		if ($allocationRequestDetail !== null)
//		{
			$exist = false;
//			foreach ($allocationSchedules as $i => $allocationSchedule)
//			{
//				if ((int)$allocationSchedule->allocation_request_detail_id === (int)$allocationRequestDetailId)
//				{
//					$exist = true;
//					break;
//				}
//			}
			
			foreach ($allocationClassRequests as $i => $allocationClassRequest)
			{
				if ((int)$allocationClassRequest->allocationRequestDetail->user_id === (int)$userId)
				{
					$exist = true;
					break;
				}
			}


			if (!$exist)
			{
//				if (!empty($this->class->room_id) && count($this->schedules) < $this->class->room->capacity - count($this->class->allocationSchedules))
//				{
//					$allocationSchedule = new AllocationSchedule();
//					$allocationSchedule->allocation_request_detail_id = $allocationRequestDetailId;
//					$allocationSchedule->allocation_class_id = $this->class->room_id;
//					$this->schedules[] = $allocationSchedule;
//					
					$allocationClassRequest = new AllocationClassRequest();
					$allocationClassRequest->allocation_request_detail_id = $allocationRequestDetailId;
					$allocationClassRequest->allocation_class_id = $this->class->room_id;
					$this->schedules[] = $allocationClassRequest;
//				}
			}
//		}
	}

	public function removeAllocationScheduleAt($index)
	{
		array_splice($this->schedules, $index, 1);
	}
	
	public function resetAllocationSchedules()
	{
		$this->schedules = array();
	}
	
	public function save($dbConnection)
	{
		$dbTransaction = $dbConnection->beginTransaction();
		try
		{
			$valid = $this->validate() && $this->flush();
			if ($valid)
				$dbTransaction->commit();
			else
				$dbTransaction->rollback();
		}
		catch (Exception $e)
		{
			$dbTransaction->rollback();
			$valid = false;
		}

		return $valid;
	}
	
	public function validate()
	{
		$valid = $this->class->validate();
		
		$valid = $this->validateSchedulesCount() && $valid;
		
		if ($valid)
		{
			$valid = $this->validateRemaining() && $valid;

			foreach ($this->schedules as $schedule)
			{
				$fields = array('allocation_request_detail_id');
				$valid = $schedule->validate($fields) && $valid;
			}
		}

		return $valid;
	}
	
	public function validateSchedulesCount()
	{
		$valid = true;
		if (count($this->schedules) === 0)
		{
			$valid = false;
			$this->class->addError('error', 'Form tidak ada data untuk insert database. Minimal satu data schedule untuk melakukan penyimpanan.');
		}
		
		return $valid;
	}
	
	public function validateRemaining()
	{
		$valid = true;
		if (count($this->schedules) > $this->class->room->capacity - count($this->class->allocationClassRequests))
		{
			$valid = false;
			$this->class->addError('error', 'Student error.');
		}
		
		return $valid;
	}
	
	public function flush()
	{
		$valid = $this->class->save(false);
		
		foreach ($this->schedules as $schedule)
		{
			if ($schedule->isNewRecord)
				$schedule->allocation_class_id = $this->class->id;
			
			$valid = $schedule->save(false) && $valid;
			
//			$allocationRequest = AllocationRequest::model()->findByPk($schedule->allocation_request_id);
//			if ($allocationRequest !== null)
//			{
//				$allocationRequest->is_inactive = true;
//				$allocationRequest->save();
//			}
		}
		
		$currentDate = $this->class->date_start;
		
		$i = 0;
		if($this->class->schedulePackageShift->schedulePackage->shift_length == 0)
		{	$valid = false;
			$this->class->addError('error', 'Shift Length cannot be null');
		}
		if($valid)
		{
			while ($i < ceil($this->class->schedulePackageShift->schedulePackage->material->course_length / $this->class->schedulePackageShift->schedulePackage->shift_length))
			{
				$dayNumber = date('N', strtotime($currentDate));

				if ((int)$dayNumber === 1 && $this->class->schedulePackageShift->schedulePackage->is_monday)
					$dayValid = true;
				else if ((int)$dayNumber === 2 && $this->class->schedulePackageShift->schedulePackage->is_tuesday)
					$dayValid = true;
				else if ((int)$dayNumber === 3 && $this->class->schedulePackageShift->schedulePackage->is_wednesday)
					$dayValid = true;
				else if ((int)$dayNumber === 4 && $this->class->schedulePackageShift->schedulePackage->is_thursday)
					$dayValid = true;
				else if ((int)$dayNumber === 5 && $this->class->schedulePackageShift->schedulePackage->is_friday)
					$dayValid = true;
				else if ((int)$dayNumber === 6 && $this->class->schedulePackageShift->schedulePackage->is_saturday)
					$dayValid = true;
				else if ((int)$dayNumber === 7 && $this->class->schedulePackageShift->schedulePackage->is_sunday)
					$dayValid = true;
				else
					$dayValid = false;

				if ($dayValid)
				{
					$allocationClassDate = new AllocationClassDate();
					$allocationClassDate->class_date = $currentDate;
					$allocationClassDate->allocation_class_id = $this->class->id;
					$allocationClassDate->class_shift_length = $this->class->schedulePackageShift->schedulePackage->shift_length;

					$valid = $allocationClassDate->save() && $valid;

					$i++;
				}

				$currentDate = date('Y-m-d', strtotime('+1 days', strtotime($currentDate)));
			}
		}
		
		

		return $valid;
	}
}
