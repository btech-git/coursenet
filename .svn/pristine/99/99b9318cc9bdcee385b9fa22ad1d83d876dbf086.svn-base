<?php

/**
 * @property integer $id
 * @property string $timedate
 * @property string $full_name
 * @property string $date_of_birth
 * @property string $address
 * @property string $phone
 * @property string $mobile_phone
 * @property string $parent_name
 * @property string $education
 * @property string $major
 * @property string $university
 * @property string $npwp
 * @property string $bank_name
 * @property string $bank_branch
 * @property string $bank_account_number
 * @property string $bank_account_name
 * @property string $description
 * @property string $commission
 * @property string $file_extension
 * @property integer $is_female
 * @property integer $is_inactive
 *
 * @property User[] $users
 */
class InformationBase extends ActiveRecord
{
	//custom property
	public $file;
	
	public function tableName()
	{
		return 'tblcn_information';
	}

	public function rules()
	{
		return array(
			array('timedate, full_name', 'required'),
			array('is_female, is_inactive', 'numerical', 'integerOnly'=>true),
			array('full_name, phone, mobile_phone, parent_name, major, university, npwp, bank_name, bank_branch, bank_account_number, bank_account_name', 'length', 'max'=>60),
			array('education', 'length', 'max'=>30),
			array('commission', 'length', 'max'=>10),
			array('file_extension', 'safe'),
			array('file', 'file', 'types' => 'jpg, gif, png', 'maxSize' => 1024 * 1024 * 10, 'allowEmpty' => true,
				'wrongType' => 'Please upload only images in the format jpg, gif, png', 'on' => 'insert',
				'tooLarge' => 'The file was larger than 10MB. Please upload a smaller file.', 'on' => 'insert'),
			array('date_of_birth, address, description', 'safe'),
			// The following rule is used by search().
			array('id, timedate, full_name, date_of_birth, address, phone, mobile_phone, parent_name, education, major, university, npwp, bank_name, bank_branch, bank_account_number, bank_account_name, description, commission, file_extension, is_female, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'users' => array(self::HAS_MANY, 'User', 'information_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'timedate' => 'Timedate',
			'full_name' => 'Full Name',
			'date_of_birth' => 'Date Of Birth',
			'address' => 'Address',
			'phone' => 'Phone',
			'mobile_phone' => 'Mobile Phone',
			'parent_name' => 'Parent Name',
			'education' => 'Education',
			'major' => 'Major',
			'university' => 'University',
			'npwp' => 'Npwp',
			'bank_name' => 'Bank Name',
			'bank_branch' => 'Bank Branch',
			'bank_account_number' => 'Bank Account Number',
			'bank_account_name' => 'Bank Account Name',
			'description' => 'Description',
			'commission' => 'Commission',
			'file_extension' => 'File Extension',
			'is_female' => 'Is Female',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.timedate', $this->timedate, true);
		$criteria->compare('t.full_name', $this->full_name, true);
		$criteria->compare('t.date_of_birth', $this->date_of_birth, true);
		$criteria->compare('t.address', $this->address, true);
		$criteria->compare('t.phone', $this->phone, true);
		$criteria->compare('t.mobile_phone', $this->mobile_phone, true);
		$criteria->compare('t.parent_name', $this->parent_name, true);
		$criteria->compare('t.education', $this->education, true);
		$criteria->compare('t.major', $this->major, true);
		$criteria->compare('t.university', $this->university, true);
		$criteria->compare('t.npwp', $this->npwp, true);
		$criteria->compare('t.bank_name', $this->bank_name, true);
		$criteria->compare('t.bank_branch', $this->bank_branch, true);
		$criteria->compare('t.bank_account_number', $this->bank_account_number, true);
		$criteria->compare('t.bank_account_name', $this->bank_account_name, true);
		$criteria->compare('t.description', $this->description, true);
		$criteria->compare('t.commission', $this->commission, true);
		$criteria->compare('t.file_extension', $this->file_extension, true);
		$criteria->compare('t.is_female', $this->is_female);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
