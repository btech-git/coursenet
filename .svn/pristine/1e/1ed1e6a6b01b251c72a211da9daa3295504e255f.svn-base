<?php
class ClassAttendanceComponent extends CComponent{
	public $header;
	public $details;
	
	public function __construct($header, array $details)
	{
		$this->header = $header;
		$this->details = $details;
	}
	
	public function generateCodeNumber($currentMonth, $currentYear)
	{
		$classAttendanceHeader = ClassAttendanceHeader::model()->find(array(
			'order' => 'id DESC',
		));

		if ($classAttendanceHeader !== null)
			$this->header->setCodeNumber($classAttendanceHeader->cn_ordinal, $classAttendanceHeader->cn_month, $classAttendanceHeader->cn_year);

		$this->header->setCodeNumberByNext($currentMonth, $currentYear);
	}
	
	public function addDetail($id)
	{
		if (!empty ($id)) {
			$exist = FALSE;

			//validate if already choosen
			foreach ($this->details as $detail)
			{
				if ($detail->allocation_class_request_id == $id)
				{
					$exist = TRUE;
					break;
				}
			}

			if (!$exist)
			{
				$detail = new ClassAttendanceDetail();
				$detail->allocation_class_request_id = $id;
				$this->details[] = $detail;
			}

		}
	}
	
	public function validateDetailsCount()
	{
		$valid = true;
		if (count($this->details) === 0)
		{
			$valid = false;
			$this->header->addError('error', 'No Details Found');
		}
		
		return $valid;
	}
	
	public function validate()
	{
		$valid = $this->header->validate();
		if (!$valid)
			$this->header->addError('error', 'Header Error');
		else
		{
			$valid = $this->validateDetailsCount() && $valid;
			if (!$valid)
				$this->header->addError('error', 'Validate Details Error');		
		}
		
		if (count($this->details) > 0)
		{
			foreach ($this->details as $detail)
			{
				$fields = array('allocation_class_request_id');
				$valid = $detail->validate($fields) && $valid;
			}
		}
		else
			$valid = false;

		return $valid;
	}
	
	public function flush()
	{
		$valid = $this->header->save(false);
		
		foreach ($this->details as $detail)
		{
			if ($detail->isNewRecord)
				$detail->class_attendance_header_id = $this->header->id;

			$valid = $detail->save(false) && $valid;
		}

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
			$valid = false;
			$this->header->addError('error', $e->getMessage());
		}

		return $valid;
	}
}
