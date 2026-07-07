<?php

class UserIdentity extends CUserIdentity
{
	private $_id;

	public function getId()
	{
		return $this->_id;
	}

	public function authenticate()
	{
		$record = User::model()->findByAttributes(array('email'=>$this->username, 'user_category_id' => $this->category_id));

		if ($record === null)
			$this->errorCode = self::ERROR_USERNAME_INVALID;
		else if (!$record->checkPassword($this->password))
			$this->errorCode = self::ERROR_PASSWORD_INVALID;
		else
		{
			$this->_id = $record->id;
			$this->setState('table', $record->tableName());
			$this->errorCode = self::ERROR_NONE;
			
			if($this->category_id == 2)
				Yii::app()->session['isLecturer'] = 'lecturer';
		}

		return !$this->errorCode;
	}
}