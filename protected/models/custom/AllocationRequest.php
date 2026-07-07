<?php

class AllocationRequest extends AllocationRequestBase
{
	const CN_CONSTANT = 'AR';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function generateCodeNumber($currentMonth, $currentYear)
	{
		$allocationRequest = AllocationRequest::model()->find(array(
			'order' => 'id DESC',
		));
		
		if ($allocationRequest !== null)
			$this->setCodeNumber($allocationRequest->cn_ordinal, $allocationRequest->cn_month, $allocationRequest->cn_year);
		
		$this->setCodeNumberByNext($currentMonth, $currentYear);
	}
}