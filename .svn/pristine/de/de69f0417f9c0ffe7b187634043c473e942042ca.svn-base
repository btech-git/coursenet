<?php

class AllocationRequestComponent extends CComponent
{
	public $header;
	public $details;

	public function __construct($header, array $details)
	{
		$this->header = $header;
		$this->details = $details;
	}

	public function generateCodeNumber($currentMonth, $currentYear)
	{
		$allocationRequest = AllocationRequest::model()->find(array(
			'order' => 'id DESC',
		));
		
		if ($allocationRequest !== null)
			$this->header->setCodeNumber($allocationRequest->cn_ordinal, $allocationRequest->cn_month, $allocationRequest->cn_year);
		
		$this->header->setCodeNumberByNext($currentMonth, $currentYear);
	}
	
	
	public function addDetail($id)
	{
		$user = User::model()->findByPk($id);

		if ($user !== null)
		{
			$exist = false;
			foreach ($this->details as $i => $detail)
			{
				if ($user->id === $detail->user_id)
				{
					$exist = true;
					break;
				}
			}

			if (!$exist)
			{
				
				if(empty($this->header->promotion_id) || (!empty($this->header->promotion->number_of_student) && count($this->details) < $this->header->promotion->number_of_student))
				{
					$detail = new AllocationRequestDetail();
					$detail->user_id = $user->id;
					$this->details[] = $detail;
				}

			}
		}
	}
	
	public function resetDetails()
	{
		$this->details = array();
	}

	
	public function removeDetailAt($index)
	{
		array_splice($this->details, $index, 1);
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
		$valid = $this->header->validate();

		if (count($this->details) > 0)
		{
			foreach ($this->details as $detail)
			{
				$fields = array();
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
				$detail->allocation_request_id = $this->header->id;
			
			$valid = $detail->save(false) && $valid;
		}

		return $valid;
	}
	
	
	
}
