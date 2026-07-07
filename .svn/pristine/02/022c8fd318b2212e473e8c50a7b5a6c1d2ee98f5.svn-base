<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date_start
 * @property integer $room_id
 * @property integer $schedule_package_shift_id
 * @property integer $user_id_instructor
 * @property integer $user_id_admin
 * @property integer $is_inactive
 *
 * @property SchedulePackageShift $schedulePackageShift
 * @property Room $room
 * @property User $userIdInstructor
 * @property User $userIdAdmin
 * @property AllocationClassDate[] $allocationClassDates
 * @property AllocationClassRequest[] $allocationClassRequests
 * @property AllocationSchedule[] $allocationSchedules
 */
class AllocationClassBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblcn_allocation_class';
	}

	public function rules()
	{
		return array(
			array('date_start, room_id, schedule_package_shift_id, user_id_instructor, user_id_admin', 'required'),
			array('cn_ordinal, cn_month, cn_year, room_id, schedule_package_shift_id, user_id_instructor, user_id_admin, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date_start, room_id, schedule_package_shift_id, user_id_instructor, user_id_admin, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'schedulePackageShift' => array(self::BELONGS_TO, 'SchedulePackageShift', 'schedule_package_shift_id'),
			'room' => array(self::BELONGS_TO, 'Room', 'room_id'),
			'userIdInstructor' => array(self::BELONGS_TO, 'User', 'user_id_instructor'),
			'userIdAdmin' => array(self::BELONGS_TO, 'User', 'user_id_admin'),
			'allocationClassDates' => array(self::HAS_MANY, 'AllocationClassDate', 'allocation_class_id'),
			'allocationClassRequests' => array(self::HAS_MANY, 'AllocationClassRequest', 'allocation_class_id'),
			'allocationSchedules' => array(self::HAS_MANY, 'AllocationSchedule', 'allocation_class_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'cn_ordinal' => 'Cn Ordinal',
			'cn_month' => 'Cn Month',
			'cn_year' => 'Cn Year',
			'date_start' => 'Date Start',
			'room_id' => 'Room',
			'schedule_package_shift_id' => 'Schedule Package Shift',
			'user_id_instructor' => 'User Id Instructor',
			'user_id_admin' => 'User Id Admin',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date_start', $this->date_start, true);
		$criteria->compare('t.room_id', $this->room_id);
		$criteria->compare('t.schedule_package_shift_id', $this->schedule_package_shift_id);
		$criteria->compare('t.user_id_instructor', $this->user_id_instructor);
		$criteria->compare('t.user_id_admin', $this->user_id_admin);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
