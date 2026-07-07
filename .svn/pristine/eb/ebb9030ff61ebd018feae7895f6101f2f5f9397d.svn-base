<?php

class AllocationRequestComponentPublic extends CComponent
{
	public $header;
	public $emails;
	public $userId = '';

	public function __construct($header, array $emails)
	{
		$this->header = $header;
		$this->emails = $emails;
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
	
	public function removeDetailAt($index)
	{
		array_splice($this->emails, $index, 1);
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

		foreach ($this->emails as $i => $email)
		{
			$user = User::model()->findByAttributes(array(
				'email' => $email[0],
				'user_category_id' => 3,
			));
			
			if ($user === null)
			{
				if(!$email[0]=='')
				{
					$this->emails[$i][1] = "Email tidak terdaftar";
					$valid = false;
				}
			}
			else
				$this->emails[$i][2] = $user->id;
		}

		return $valid;
	}
	
	public function flush()
	{
		$valid = $this->header->save(false);
		
		$detail = new AllocationRequestDetail();
		$detail->user_id = $this->userId;
		$detail->allocation_request_id = $this->header->id;
		
		$valid = $detail->save(false) && $valid;
		
		
		foreach ($this->emails as $i => $email)
		{
			if(!$email[0]=='')
			{
				$detail = new AllocationRequestDetail();
				$detail->user_id = $email[2];
				$detail->allocation_request_id = $this->header->id;

				$valid = $detail->save(false) && $valid;
			}
		}

		return $valid;
	}
	
	
}
