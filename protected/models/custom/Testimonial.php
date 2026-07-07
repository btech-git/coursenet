<?php

class Testimonial extends TestimonialBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function searchLatestTestimonial(){
			
			$criteria= new CDbCriteria();
			$criteria->order = 'id DESC';
			$criteria->limit = 4;
		
			$data = Testimonial::model()->findAll($criteria);
		
			return $data;
	}
}