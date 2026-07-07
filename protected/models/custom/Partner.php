<?php

class Partner extends PartnerBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function searchLatestPartner(){
			
			$criteria= new CDbCriteria();
			$criteria->order = 'id DESC';
			$criteria->limit = 4;
		
			$data = Partner::model()->findAll($criteria);
		
			return $data;
	}
}