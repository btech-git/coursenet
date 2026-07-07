<?php

/**
 * @property integer $id
 * @property string $code
 * @property integer $shift_length
 * @property integer $shift_id
 * @property integer $shift_package_category_id
 * @property integer $is_monday
 * @property integer $is_tuesday
 * @property integer $is_wednesday
 * @property integer $is_thursday
 * @property integer $is_friday
 * @property integer $is_saturday
 * @property integer $is_sunday
 * @property integer $is_inactive
 *
 * @property AllocationClass[] $allocationClasses
 * @property AllocationRequest[] $allocationRequests
 * @property AllocationRequest[] $allocationRequests1
 * @property Shift $shift
 * @property ShiftPackageCategory $shiftPackageCategory
 */
class ShiftPackageBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblcn_shift_package';
	}

	public function rules()
	{
		return array(
			array('shift_id, shift_package_category_id', 'required'),
			array('shift_length, shift_id, shift_package_category_id, is_monday, is_tuesday, is_wednesday, is_thursday, is_friday, is_saturday, is_sunday, is_inactive', 'numerical', 'integerOnly'=>true),
			array('code', 'length', 'max'=>20),
			// The following rule is used by search().
			array('id, code, shift_length, shift_id, shift_package_category_id, is_monday, is_tuesday, is_wednesday, is_thursday, is_friday, is_saturday, is_sunday, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'allocationClasses' => array(self::HAS_MANY, 'AllocationClass', 'shift_package_id'),
			'allocationRequests' => array(self::HAS_MANY, 'AllocationRequest', 'shift_package_id_alternative'),
			'allocationRequests1' => array(self::HAS_MANY, 'AllocationRequest', 'shift_package_id_main'),
			'shift' => array(self::BELONGS_TO, 'Shift', 'shift_id'),
			'shiftPackageCategory' => array(self::BELONGS_TO, 'ShiftPackageCategory', 'shift_package_category_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'code' => 'Code',
			'shift_length' => 'Shift Length',
			'shift_id' => 'Shift',
			'shift_package_category_id' => 'Shift Package Category',
			'is_monday' => 'Is Monday',
			'is_tuesday' => 'Is Tuesday',
			'is_wednesday' => 'Is Wednesday',
			'is_thursday' => 'Is Thursday',
			'is_friday' => 'Is Friday',
			'is_saturday' => 'Is Saturday',
			'is_sunday' => 'Is Sunday',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.code', $this->code, true);
		$criteria->compare('t.shift_length', $this->shift_length);
		$criteria->compare('t.shift_id', $this->shift_id);
		$criteria->compare('t.shift_package_category_id', $this->shift_package_category_id);
		$criteria->compare('t.is_monday', $this->is_monday);
		$criteria->compare('t.is_tuesday', $this->is_tuesday);
		$criteria->compare('t.is_wednesday', $this->is_wednesday);
		$criteria->compare('t.is_thursday', $this->is_thursday);
		$criteria->compare('t.is_friday', $this->is_friday);
		$criteria->compare('t.is_saturday', $this->is_saturday);
		$criteria->compare('t.is_sunday', $this->is_sunday);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
