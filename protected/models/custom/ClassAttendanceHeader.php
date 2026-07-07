<?php

class ClassAttendanceHeader extends ClassAttendanceHeaderBase
{
	const CN_CONSTANT = 'ATT';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
}