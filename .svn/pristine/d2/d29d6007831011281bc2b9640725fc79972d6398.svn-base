<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $note
 * @property integer $room_id
 * @property integer $allocation_class_date_id
 * @property integer $user_id_instructor
 * @property integer $is_inactive
 *
 * @property ClassAttendanceDetail[] $classAttendanceDetails
 * @property AllocationClassDate $allocationClassDate
 * @property Room $room
 * @property User $userIdInstructor
 */
class ClassAttendanceHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblcn_class_attendance_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, room_id, allocation_class_date_id, user_id_instructor', 'required'),
			array('cn_ordinal, cn_month, cn_year, room_id, allocation_class_date_id, user_id_instructor, is_inactive', 'numerical', 'integerOnly'=>true),
			array('note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, note, room_id, allocation_class_date_id, user_id_instructor, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'classAttendanceDetails' => array(self::HAS_MANY, 'ClassAttendanceDetail', 'class_attendance_header_id'),
			'allocationClassDate' => array(self::BELONGS_TO, 'AllocationClassDate', 'allocation_class_date_id'),
			'room' => array(self::BELONGS_TO, 'Room', 'room_id'),
			'userIdInstructor' => array(self::BELONGS_TO, 'User', 'user_id_instructor'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'cn_ordinal' => 'Cn Ordinal',
			'cn_month' => 'Cn Month',
			'cn_year' => 'Cn Year',
			'date' => 'Date',
			'note' => 'Note',
			'room_id' => 'Room',
			'allocation_class_date_id' => 'Allocation Class Date',
			'user_id_instructor' => 'User Id Instructor',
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
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.room_id', $this->room_id);
		$criteria->compare('t.allocation_class_date_id', $this->allocation_class_date_id);
		$criteria->compare('t.user_id_instructor', $this->user_id_instructor);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
