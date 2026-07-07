<?php

class SchedulePackageComponent extends CController
{
	public $schedulePackage;		
	public $subjects;		
	public $shifts;

	
	public function __construct($schedulePackage, array $subjects, array $shifts)
	{
		$this->schedulePackage = $schedulePackage;
		$this->subjects = $subjects;
		$this->shifts = $shifts;
	}
	
	public function validateDetailsCount()
	{
		$valid = true;
		if (count($this->subjects) == 0)
		{
			$valid = false;
			$this->schedulePackage->addError('error', 'Form tidak ada data untuk insert database. Minimal satu data detail untuk melakukan penyimpanan.');
		}
		
		return $valid;
	}
    	
	public function validate()
	{
		$valid = $this->schedulePackage->validate();									
		
		$valid = $this->validateDetailsCount() && $valid;					
		
		foreach ($this->subjects as $subject)
		{
			$fields = array('subject');
			$valid = $subject->validate($fields) && $valid;
		}
		
		return $valid;
	}
	
	public function flush()
    {
        $valid = $this->schedulePackage->save(false);

		foreach ($this->subjects as $subject)
		{
			if ($subject->isNewRecord)
				$subject->schedule_package_id = $this->schedulePackage->id;

			$valid = $subject->save(false) && $valid;
		}
		
	//	SchedulePackageShift::model()->deleteAllByAttributes(array('schedule_package_id' => $this->schedulePackage->id));

		
		$schedulePackageShiftsCurrent = SchedulePackageShift::model()->findAllByAttributes(array('schedule_package_id' => $this->schedulePackage->id));
		
		foreach ($schedulePackageShiftsCurrent as $schedulePackageShiftCurrent)
		{
			$schedulePackageShiftCurrent->is_inactive = 1;
			$schedulePackageShiftCurrent->save(false);
		}
		
		foreach ($this->shifts as $shift)
		{
			$schedulePackageShiftCheck = SchedulePackageShift::model()->resetScope()->findByAttributes(array('schedule_package_id' => $this->schedulePackage->id, 'shift_id' =>$shift->shift_id ));
			
			if($schedulePackageShiftCheck)
			{
				$schedulePackageShiftCheck->is_inactive = 0 ;
				$valid = $schedulePackageShiftCheck->save(false) && $valid;;
			}
			else
			{
				$shift->schedule_package_id = $this->schedulePackage->id;

				if (!empty($shift->shift_id))
					$valid = $shift->save(false) && $valid;
			}
			
			
		}

		return $valid;
    }
	
	public function flushShift()
	{
		
		return $valid;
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
			$this->schedulePackage->addError('error', 'Exception Error');
			$valid = false;
		}

        return $valid;
    }
}