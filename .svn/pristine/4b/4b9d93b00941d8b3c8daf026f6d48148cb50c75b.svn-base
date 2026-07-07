<?php

class UserIdentity extends CUserIdentity
{
	private $_id;
	private $userCategoryId;
	
	public function __construct($username, $password, $userCategoryId)
	{
		$this->username = $username;
		$this->password = $password;
		$this->userCategoryId = $userCategoryId;
	}

	public function getId()
	{
		return $this->_id;
	}

	public function authenticate()
	{
		$record = User::model()->findByAttributes(array('email'=>$this->username, 'user_category_id' => $this->userCategoryId));

		if ($record === null)
			$this->errorCode = self::ERROR_USERNAME_INVALID;
		else if (!$record->checkPassword($this->password))
			$this->errorCode = self::ERROR_PASSWORD_INVALID;
		else
		{
			$this->_id = $record->id;
			$this->setState('table', $record->tableName());
			$this->errorCode = self::ERROR_NONE;
		}

		return !$this->errorCode;
	}
}