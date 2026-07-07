<?php

class SchedulePackage extends SchedulePackageBase
{
	const CN_CONSTANT = 'SCH';
	
	const IS_MONDAY = 'Senin';
	const IS_TUESDAY = 'Selasa';
	const IS_WEDNESDAY = 'Rabu';
	const IS_THURSDAY = 'Kamis';
	const IS_FRIDAY = 'Jumat';
	const IS_SATURDAY = 'Sabtu';
	const IS_SUNDAY = 'Minggu';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function generateCodeNumber($currentMonth, $currentYear)
	{
		$schedulePackage = SchedulePackage::model()->find(array(
			'order' => 'id DESC',
		));
		
		if ($schedulePackage !== null)
			$this->setCodeNumber($schedulePackage->cn_ordinal, $schedulePackage->cn_month, $schedulePackage->cn_year);
		
		$this->setCodeNumberByNext($currentMonth, $currentYear);
	}
	
	public function getSchedulePackageDescription()
	{
		$description = $this->code . ' | '. $this->name . ' | '. $this->days. ' | '. $this->shifts;

		return $description;
	}
	
	public function getShifts()
	{
		$shifts='';
		
		foreach($this->schedulePackageShifts as $schedulePackageShift)
		{
			if($shifts!=='')
			{
				$shifts = $shifts.' | ';
			}
			
			
			$shifts= $shifts. $schedulePackageShift->shift->shiftDesc;
		}
		
		
		return $shifts;
	}
	
	public function getDays()
	{
		$days='';
		
		if($this->is_monday) 
		{
			$days =  $days.self::IS_MONDAY;
		}
		
		if($this->is_tuesday)
		{
			if($days!=='')
			{
				$days = $days.', ';
			}
			
			$days = $days.self::IS_TUESDAY;
		}
		
		if($this->is_wednesday)
		{
			if($days!=='')
			{
				$days = $days.', ';
			}
			
			$days = $days . self::IS_WEDNESDAY;
		}
		if($this->is_thursday)
		{
			if($days!=='')
			{
				$days = $days.', ';
			}
			
			$days = $days . self::IS_THURSDAY;
		}
		
		if($this->is_friday)
		{
			if($days!=='')
			{
				$days = $days.', ';
			}
			
			$days = $days . self::IS_FRIDAY;
		}
		
		if($this->is_saturday)
		{
			if($days!=='')
			{
				$days = $days.', ';
			}
			
			$days = $days . self::IS_SATURDAY;
		}
		
		if($this->is_sunday)
		{
			if($days!=='')
			{
				$days = $days.', ';
			}
			
			$days = $days . self::IS_SUNDAY;
		}
		
		return $days;
	}
}