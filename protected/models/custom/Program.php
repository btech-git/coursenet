<?php

class Program extends ProgramBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function searchLatestProgram($limit){
			
		$criteria= new CDbCriteria();
		$criteria->order = 'id DESC';
		$criteria->limit = $limit;

		$data = Program::model()->findAll($criteria);

		return $data;
	}
}