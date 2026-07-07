<?php

class Shift extends ShiftBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getShiftDesc()
	{
		return $this->name . '  ' . $this->description;
	}
}