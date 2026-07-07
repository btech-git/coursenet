<?php

class MaterialGallery extends MaterialGalleryBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function searchByMaterial($materialId){
			
		$criteria= new CDbCriteria();
		$criteria->condition = 'material_id = :materialId';
		$criteria->params = array(':materialId'=>"$materialId",);
		$data = MaterialGallery::model()->findAll($criteria);

		return $data;
	}
}