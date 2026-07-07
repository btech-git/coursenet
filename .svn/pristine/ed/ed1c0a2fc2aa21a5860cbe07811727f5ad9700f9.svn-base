<?php

/**
 * @property integer $id
 * @property integer $schedule_package_id
 * @property integer $shift_id
 * @property integer $is_inactive
 *
 * @property AllocationRequest[] $allocationRequests
 * @property AllocationRequest[] $allocationRequests1
 * @property SchedulePackage $schedulePackage
 * @property Shift $shift
 */
class SchedulePackageShiftBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblcn_schedule_package_shift';
	}

	public function rules()
	{
		return array(
			array('schedule_package_id, shift_id', 'required'),
			array('schedule_package_id, shift_id, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, schedule_package_id, shift_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'allocationRequests' => array(self::HAS_MANY, 'AllocationRequest', 'schedule_package_shift_id_alternative'),
			'allocationRequests1' => array(self::HAS_MANY, 'AllocationRequest', 'schedule_package_shift_id_main'),
			'schedulePackage' => array(self::BELONGS_TO, 'SchedulePackage', 'schedule_package_id'),
			'shift' => array(self::BELONGS_TO, 'Shift', 'shift_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'schedule_package_id' => 'Schedule Package',
			'shift_id' => 'Shift',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.schedule_package_id', $this->schedule_package_id);
		$criteria->compare('t.shift_id', $this->shift_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
