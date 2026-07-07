<?php

class Journal extends JournalBase
{
	public $file; 

	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getShortDesc($length = 30)
	{
		return implode(" ", array_splice((explode(" ", $this->description)), 0, $length));
	}
	
	public function searchByCategory($categoryID){
			
			$criteria= new CDbCriteria();
			$criteria->order = 'id DESC';
			$criteria->condition = 'journal_category_id = :categoryID';
			$criteria->params = array(':categoryID'=>$categoryID,);
			$data = Journal::model()->findAll($criteria);
		
			return $criteria;
	}
	
	public function searchLatestJournal($limit){
			
			$criteria= new CDbCriteria();
			$criteria->order = 'id DESC';
			$criteria->limit = $limit;
		
			$data = Journal::model()->findAll($criteria);
		
			return $data;
	}
	
	public function searchLatestJournalWithoutLimit(){
			
			$criteria= new CDbCriteria();
			$criteria->order = 'id DESC';
		
			$data = Journal::model()->findAll($criteria);
		
			return $data;
	}
	
	public function searchJournalByCategory($categoryID){
			
			$criteria= new CDbCriteria();
			$criteria->condition = 'journal_category_id=:categoryID';
			$criteria->params = array(':categoryID'=>$categoryID);
			$criteria->order = 'id DESC';
			
			$data = Journal::model()->findAll($criteria);
		
			return $criteria;
	}
	
	public function searchLatestJournalWithoutLimitCriteria(){
			
			$criteria= new CDbCriteria();
			$criteria->order = 'id DESC';
		
			$data = Journal::model()->findAll($criteria);
		
			return $criteria;
	}
	
	public function searchLatestRelatedJournal($limit, $categoryID, $journalID){
			
			$criteria= new CDbCriteria();
			$criteria->order = 'id DESC';
			$criteria->limit = $limit;
			$criteria->condition = 'journal_category_id = :categoryID AND id <> :journalID';
			$criteria->params = array(':categoryID'=>$categoryID, ':journalID' => $journalID);
		
			$data = Journal::model()->findAll($criteria);
		
			return $data;
	}
	
}