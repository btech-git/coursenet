<?php 
class PaymentComponent extends CComponent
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
		$paymentHeader = PaymentHeader::model()->find(array(
			'order' => 'id DESC',
		));

		if ($paymentHeader !== null)
			$this->header->setCodeNumber($paymentHeader->cn_ordinal, $paymentHeader->cn_month, $paymentHeader->cn_year);

		$this->header->setCodeNumberByNext($currentMonth, $currentYear);
	}
	
	public function getGrandTotal()
	{
		$total = 0;
		foreach ($this->details as $detail)
		{
			$total += $detail->amount;
		}
		
		return $total;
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
				$fields = array('amount');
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
			if($detail->amount <= 0) continue;
			
			if ($detail->isNewRecord)
				$detail->payment_header_id = $this->header->id;

			$valid = $detail->save(false) && $valid;
		}
		
		//update is_paid at allocation request detail table when saving payment
		$allocationRequestDetail = AllocationRequestDetail::model()->findByPk($this->header->allocation_request_detail_id);
		$allocationRequestDetail->is_paid = 1;
		$valid = $allocationRequestDetail->save(false);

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