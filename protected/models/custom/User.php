<?php

class User extends UserBase
{
	public $current_password = '';
    public $new_password = '';
    public $confirm_password = '';
	public $materialIds = array();
	public $workdaysList = array();
	public $fullName;
	
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'email' => 'Email',
			'password' => 'Password',
			'confirm_password' => 'Konfirmasi Password',
			'salt' => 'Salt',
			'activation_code' => 'Activation Code',
			'user_category_id' => 'User Category',
			'information_id' => 'Information',
			'is_inactive' => 'Is Inactive',
		);
	}
	
	public function searchForTestimony()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.email', $this->email, true);
		$criteria->compare('t.password', $this->password, true);
		$criteria->compare('t.salt', $this->salt, true);
		$criteria->compare('t.activation_code', $this->activation_code, true);
		$criteria->compare('t.user_category_id', $this->user_category_id);
		$criteria->compare('t.information_id', $this->information_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		$criteria->with = array('information');
		
		$criteria->compare('information.full_name', $this->fullName, TRUE);
		
		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getHash($word)
	{
		return sha1($this->email . $word . $this->salt);
	}

	public function checkPassword($password)
	{
		return $this->password === $this->getHash($password);
	}
	
	public function afterFind()
	{
		foreach ($this->userMaterials as $userMaterial)
			$this->materialIds[$userMaterial->material_id] = $userMaterial->material_id;
		
		foreach ($this->userShiftWorkdays as $shiftId => $userShiftWorkday)
		{
			$this->workdaysList[$userShiftWorkday->shift_id][0] = $userShiftWorkday->is_monday;
			$this->workdaysList[$userShiftWorkday->shift_id][1] = $userShiftWorkday->is_tuesday;
			$this->workdaysList[$userShiftWorkday->shift_id][2] = $userShiftWorkday->is_wednesday;
			$this->workdaysList[$userShiftWorkday->shift_id][3] = $userShiftWorkday->is_thursday;
			$this->workdaysList[$userShiftWorkday->shift_id][4] = $userShiftWorkday->is_friday;
			$this->workdaysList[$userShiftWorkday->shift_id][5] = $userShiftWorkday->is_saturday;
			$this->workdaysList[$userShiftWorkday->shift_id][6] = $userShiftWorkday->is_sunday;
		}
		
		parent::afterFind();
	}

	public function beforeSave()
	{
		if (parent::beforeSave())
		{
//			$this->updated_time = date(DATE_ATOM);
			
			$this->salt = md5(uniqid());
			$this->password = $this->getHash($this->new_password);
			
			return true;
		}
		else
			return false;
	}
	
	public function authenticatePassword($attribute, $params)
	{
		if (!$this->checkPassword($this->$attribute))
			$this->addError($attribute, 'Password is incorrect');
	}
}