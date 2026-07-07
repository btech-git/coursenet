<?php

/**
 * @property integer $id
 * @property string $memo
 * @property integer $allocation_class_request_id
 * @property integer $class_attendance_header_id
 * @property integer $is_inactive
 *
 * @property AllocationClassRequest $allocationClassRequest
 * @property ClassAttendanceHeader $classAttendanceHeader
 */
class ClassAttendanceDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblcn_class_attendance_detail';
	}

	public function rules()
	{
		return array(
			array('allocation_class_request_id, class_attendance_header_id', 'required'),
			array('allocation_class_request_id, class_attendance_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('memo', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, memo, allocation_class_request_id, class_attendance_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'allocationClassRequest' => array(self::BELONGS_TO, 'AllocationClassRequest', 'allocation_class_request_id'),
			'classAttendanceHeader' => array(self::BELONGS_TO, 'ClassAttendanceHeader', 'class_attendance_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'memo' => 'Memo',
			'allocation_class_request_id' => 'Allocation Class Request',
			'class_attendance_header_id' => 'Class Attendance Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.memo', $this->memo, true);
		$criteria->compare('t.allocation_class_request_id', $this->allocation_class_request_id);
		$criteria->compare('t.class_attendance_header_id', $this->class_attendance_header_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
