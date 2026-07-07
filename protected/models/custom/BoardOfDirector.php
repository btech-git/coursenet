<?php

class BoardOfDirector extends BoardOfDirectorBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public $file;
}