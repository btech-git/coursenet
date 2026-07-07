<?php

class ShiftPackage extends ShiftPackageBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getTimeInfo()
	{
		$nextShiftId = $this->shift_id + $this->shift_length - 1;
		
		$shift = Shift::model()->findByPk($nextShiftId);
		
		if ($shift != null)
		{
			list($startTime, ) = explode(' - ', $this->shift->description);
			list( , $lastTime) = explode(' - ', $shift->description);

			return $startTime . ' - ' . $lastTime;
		}
		else
			return '';
	}
	
	public function getDaysInfo()
	{
		$days = array();
		
		if ($this->is_monday)
			$days[] = 'Monday';
		if ($this->is_tuesday)
			$days[] = 'Tuesday';
		if ($this->is_wednesday)
			$days[] = 'Wednesday';
		if ($this->is_thursday)
			$days[] = 'Thursday';
		if ($this->is_friday)
			$days[] = 'Friday';
		if ($this->is_saturday)
			$days[] = 'Saturday';
		if ($this->is_sunday)
			$days[] = 'Sunday';
		
		return implode(', ', $days);
	}
	
	public function getShiftDetail()
	{
		return $this->shiftPackageCategory->name . ' | ' . $this->shift->name . ' | ' . $this->timeInfo . ' | ' . $this->daysInfo;
	}
	
	public function searchByMaterial($materialId)
	{
		$criteria = new CDbCriteria;
		
		$criteria->condition = 't.id NOT IN (SELECT shift_package_id FROM tblcn_schedule_package WHERE material_id = :material_id)';
		$criteria->params = array(':material_id' => $materialId);
		
		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}
}