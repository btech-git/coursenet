<?php

class AllocationClassRequest extends AllocationClassRequestBase
{
	public $allocation_request_id;
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function searchForAttendance($allocationClassId)
	{
		$criteria = new CDbCriteria;
		
		$criteria->condition = 't.allocation_class_id = :allocationClassId';
		$criteria->params = array(':allocationClassId'=>$allocationClassId);
		
		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}
}