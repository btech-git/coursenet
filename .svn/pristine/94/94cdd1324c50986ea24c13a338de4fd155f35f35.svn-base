<?php

class AllocationRequestDetail extends AllocationRequestDetailBase
{
	public $payment;	//for containing sum(paymentDetails.amount)
	
	public $information_id;
	public $material_id;
	public $shift_package_id_main;
	public $shift_package_id_alternative;
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function searchIsInstallmentIsOneAndNotFullyPaid()
	{		
		$criteria = new CDbCriteria;

		$criteria->select = 't.*, IFNULL(sum(paymentDetails.amount), 0) AS payment';	//use IFNULL() to convert sum() to zero because the allocation request detail has no payment header, which makes sum() returns NULL instead of 0
		
		$criteria->join = 
			' JOIN '. AllocationRequest::tableName().' allocationRequest ON allocationRequest.id = t.allocation_request_id
				LEFT JOIN '. PaymentHeader::tableName().' paymentHeaders ON paymentHeaders.allocation_request_detail_id = t.id
				LEFT JOIN '. PaymentDetail::tableName().' paymentDetails ON paymentDetails.payment_header_id = paymentHeaders.id
			';	//user left join to get allocation request detail that has no payment header
		
		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.user_id', $this->user_id);
		$criteria->compare('t.unit_price', $this->unit_price, true);
		$criteria->compare('t.allocation_request_id', $this->allocation_request_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);		
		$criteria->compare('allocationRequest.is_installment', 1);

		$criteria->group = 't.id';
		$criteria->having = "t.unit_price > payment";
		
		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
	
	public function getPayment(){
		$total = 0;
		foreach ($this->paymentHeaders as $paymentHeader){
			foreach ($paymentHeader->paymentDetails as $paymentDetail){
				$total += $paymentDetail->amount;
			}
		}
		
		return $total;
	}
	
	
	public function searchForAllocation()
	{
		$criteria = new CDbCriteria;
		
		$criteria->condition = 't.is_paid = 1 AND t.is_inactive = 0 AND t.id NOT IN (SELECT allocation_request_detail_id FROM tblcn_allocation_schedule)';
		
		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}
	
	
	
	
}
