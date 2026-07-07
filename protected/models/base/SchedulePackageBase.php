<?php

/**
 * @property integer $id
 * @property string $code
 * @property string $name
 * @property integer $shift_length
 * @property integer $is_monday
 * @property integer $is_tuesday
 * @property integer $is_wednesday
 * @property integer $is_thursday
 * @property integer $is_friday
 * @property integer $is_saturday
 * @property integer $is_sunday
 * @property integer $material_id
 * @property integer $shift_package_id
 * @property integer $is_inactive
 *
 * @property AllocationClass[] $allocationClasses
 * @property Material $material
 * @property ShiftPackage $shiftPackage
 * @property SchedulePackageShift[] $schedulePackageShifts
 * @property SchedulePackageSubject[] $schedulePackageSubjects
 */
class SchedulePackageBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblcn_schedule_package';
	}

	public function rules()
	{
		return array(
			array('code, name, material_id', 'required'),
			array('shift_length, is_monday, is_tuesday, is_wednesday, is_thursday, is_friday, is_saturday, is_sunday, material_id, shift_package_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('code, name', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, code, name, shift_length, is_monday, is_tuesday, is_wednesday, is_thursday, is_friday, is_saturday, is_sunday, material_id, shift_package_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'allocationClasses' => array(self::HAS_MANY, 'AllocationClass', 'schedule_package_id'),
			'material' => array(self::BELONGS_TO, 'Material', 'material_id'),
			'shiftPackage' => array(self::BELONGS_TO, 'ShiftPackage', 'shift_package_id'),
			'schedulePackageShifts' => array(self::HAS_MANY, 'SchedulePackageShift', 'schedule_package_id'),
			'schedulePackageSubjects' => array(self::HAS_MANY, 'SchedulePackageSubject', 'schedule_package_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'code' => 'Code',
			'name' => 'Name',
			'shift_length' => 'Shift Length',
			'is_monday' => 'Is Monday',
			'is_tuesday' => 'Is Tuesday',
			'is_wednesday' => 'Is Wednesday',
			'is_thursday' => 'Is Thursday',
			'is_friday' => 'Is Friday',
			'is_saturday' => 'Is Saturday',
			'is_sunday' => 'Is Sunday',
			'material_id' => 'Material',
			'shift_package_id' => 'Shift Package',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.code', $this->code, true);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.shift_length', $this->shift_length);
		$criteria->compare('t.is_monday', $this->is_monday);
		$criteria->compare('t.is_tuesday', $this->is_tuesday);
		$criteria->compare('t.is_wednesday', $this->is_wednesday);
		$criteria->compare('t.is_thursday', $this->is_thursday);
		$criteria->compare('t.is_friday', $this->is_friday);
		$criteria->compare('t.is_saturday', $this->is_saturday);
		$criteria->compare('t.is_sunday', $this->is_sunday);
		$criteria->compare('t.material_id', $this->material_id);
		$criteria->compare('t.shift_package_id', $this->shift_package_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
