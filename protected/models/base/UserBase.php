<?php

/**
 * @property integer $id
 * @property string $email
 * @property string $password
 * @property string $salt
 * @property string $activation_code
 * @property integer $user_category_id
 * @property integer $information_id
 * @property integer $is_inactive
 *
 * @property AllocationClass[] $allocationClasses
 * @property AllocationClass[] $allocationClasses1
 * @property AllocationRequestDetail[] $allocationRequestDetails
 * @property AllocationSchedule[] $allocationSchedules
 * @property Journal[] $journals
 * @property Testimonial[] $testimonials
 * @property UserCategory $userCategory
 * @property Information $information
 * @property UserMaterial[] $userMaterials
 * @property UserShiftWorkday[] $userShiftWorkdays
 */
class UserBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblcn_user';
	}

	public function rules()
	{
		return array(
			array('email,user_category_id', 'required'),
			array('email', 'email'),
			array('user_category_id, information_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('email', 'length', 'max'=>60),
			array('password, activation_code', 'length', 'max'=>40),
			array('salt', 'length', 'max'=>32),
			array('current_password, new_password, confirm_password', 'length', 'max' => 40),
			array('new_password, confirm_password', 'required', 'on' => 'insert, changePassword'),
			array('confirm_password', 'compare', 'compareAttribute' => 'new_password', 'on' => 'insert, changePassword'),
			array('current_password', 'required', 'on' => 'changePassword'),
			array('current_password', 'authenticatePassword', 'on' => 'changePassword'),
			array('materialIds', 'safe'),
			// The following rule is used by search().
			array('id, email, password, salt, activation_code, user_category_id, information_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'allocationClasses' => array(self::HAS_MANY, 'AllocationClass', 'user_id_instructor'),
			'allocationClasses1' => array(self::HAS_MANY, 'AllocationClass', 'user_id_admin'),
			'allocationRequestDetails' => array(self::HAS_MANY, 'AllocationRequestDetail', 'user_id'),
			'allocationSchedules' => array(self::HAS_MANY, 'AllocationSchedule', 'user_id'),
			'journals' => array(self::HAS_MANY, 'Journal', 'user_id'),
			'testimonials' => array(self::HAS_MANY, 'Testimonial', 'user_id'),
			'userCategory' => array(self::BELONGS_TO, 'UserCategory', 'user_category_id'),
			'information' => array(self::BELONGS_TO, 'Information', 'information_id'),
			'userMaterials' => array(self::HAS_MANY, 'UserMaterial', 'user_id'),
			'userShiftWorkdays' => array(self::HAS_MANY, 'UserShiftWorkday', 'user_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'email' => 'Email',
			'password' => 'Password',
			'salt' => 'Salt',
			'activation_code' => 'Activation Code',
			'user_category_id' => 'User Category',
			'information_id' => 'Information',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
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

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
