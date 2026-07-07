<?php

class ProgramGallery extends ProgramGalleryBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function searchByProgram($programId){
			
		$criteria= new CDbCriteria();
		$criteria->condition = 'program_id = :programId';
		$criteria->params = array(':programId'=>"$programId",);
		$data = ProgramGallery::model()->findAll($criteria);

		return $data;
	}
}