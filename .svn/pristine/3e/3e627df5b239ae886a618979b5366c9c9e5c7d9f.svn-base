<?php

class PaymentHeader extends PaymentHeaderBase
{
	const CN_CONSTANT = 'PAY';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getGrandTotal()
	{
		$total = 0;
		foreach ($this->paymentDetails as $detail)
		{
			$total += $detail->amount;
		}
		
		return $total;
	}
}