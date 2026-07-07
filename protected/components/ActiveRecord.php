<?php

class ActiveRecord extends CActiveRecord
{
	const ACTIVE = 0;
	const INACTIVE = 1;
	const ACTIVE_LITERAL = 'Active';
	const INACTIVE_LITERAL = 'Inactive';
	
	public $oldAttributes = array();
	public $error;
	
	const IS_MONDAY = 'Senin';
	const IS_TUESDAY = 'Selasa';
	const IS_WEDNESDAY = 'Rabu';
	const IS_THURSDAY = 'Kamis';
	const IS_FRIDAY = 'Jumat';
	const IS_SATURDAY = 'Sabtu';
	const IS_SUNDAY = 'Minggu';
	
	
	const IS_CASH = 'Cash';
	const IS_INSTALLMENT = 'Installment';
	
	const IS_BANNER = 'Banner Image';
	const IS_AD = 'Advertising Image';
	
	public function getInstallmentStatus()
	{
		$status='';
		
		if($this->is_installment == 0)
		{
			$status = self::IS_CASH;
		}else if ($this->is_installment==1)
		{
			$status = self::IS_INSTALLMENT;
		}

		return $status;
	}
	
	public function getWorkingDays()
	{
		$workingDay='';
		
		if($this->is_monday) 
		{
			$workingDay =  $workingDay.self::IS_MONDAY;
		}
		
		if($this->is_tuesday)
		{
			if($workingDay!=='')
			{
				$workingDay = $workingDay.', ';
			}
			
			$workingDay = $workingDay.self::IS_TUESDAY;
		}
		
		if($this->is_wednesday)
		{
			if($workingDay!=='')
			{
				$workingDay = $workingDay.', ';
			}
			
			$workingDay = $workingDay . self::IS_WEDNESDAY;
		}
		if($this->is_thursday)
		{
			if($workingDay!=='')
			{
				$workingDay = $workingDay.', ';
			}
			
			$workingDay = $workingDay . self::IS_THURSDAY;
		}
		
		if($this->is_friday)
		{
			if($workingDay!=='')
			{
				$workingDay = $workingDay.', ';
			}
			
			$workingDay = $workingDay . self::IS_FRIDAY;
		}
		
		if($this->is_saturday)
		{
			if($workingDay!=='')
			{
				$workingDay = $workingDay.', ';
			}
			
			$workingDay = $workingDay . self::IS_SATURDAY;
		}
		
		if($this->is_sunday)
		{
			if($workingDay!=='')
			{
				$workingDay = $workingDay.', ';
			}
			
			$workingDay = $workingDay . self::IS_SUNDAY;
		}
		
		return $workingDay;
	}

	public function getStatus()
	{
		return ($this->is_inactive) ? self::INACTIVE_LITERAL : self::ACTIVE_LITERAL;
	}
	
	public function getContent()
	{
		if($this->category==1){
			return self::IS_BANNER;
		}else if ($this->category==2)
		{
			return self::IS_AD;
		}
	}

	public function scopes()
	{
		$alias = $this->getTableAlias();
		
		return array(
			'active'=>array(
				'condition'=>"{$alias}.is_inactive = :is_inactive",
				'params'=>array(':is_inactive'=>self::ACTIVE),
			),
			'inactive'=>array(
				'condition'=>"{$alias}.is_inactive = :is_inactive",
				'params'=>array(':is_inactive'=>self::INACTIVE),
			),
			'latest'=>array(
				'order'=>"{$alias}.id DESC",
			),
			'oldest'=>array(
				'order'=>"{$alias}.id ASC",
			),
		);
	}

	public function limit($num = 10)
	{
		$this->getDbCriteria()->mergeWith(array('limit'=>$num));

		return $this;
	}
	
	public function defaultScope()
	{
		$alias = $this->getTableAlias(false, false);

		return array(
			'condition' => "{$alias}.is_inactive = :is_inactive",
			'params' => array(':is_inactive' => self::ACTIVE),
		);
	}
	
//	protected function afterFind()
//	{
//		parent::afterFind();
//
//		$this->oldAttributes = $this->attributes;
//	}
//
//	protected function afterSave()
//	{
//		parent::afterSave();
//
//		$history = new History();
//		$history->table_name = $this->tableName();
//		$history->record_id = $this->id;
//		
//		$history->new_data = serialize($this->attributes);
//		if (!$this->isNewRecord)
//			$history->old_data = serialize($this->oldAttributes);
//		
//		if (!Yii::app()->user->isGuest)
//		{
//			$user = Admin::model()->active()->findByPk(Yii::app()->user->id);
//			$history->user_data = serialize($user->attributes);
//			$history->user_table = $user->tableName();
//		}
//		
//		$history->time = date(DATE_ATOM);
//
//		$history->save();
//	}
}