<?php

/**
 * @property integer $id
 * @property integer $allocation_request_detail_id
 * @property integer $allocation_class_id
 * @property integer $is_inactive
 *
 * @property AllocationClass $allocationClass
 * @property AllocationRequestDetail $allocationRequestDetail
 * @property ClassAttendanceDetail[] $classAttendanceDetails
 */
class AllocationClassRequestBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblcn_allocation_class_request';
	}

	public function rules()
	{
		return array(
			array('allocation_request_detail_id, allocation_class_id', 'required'),
			array('allocation_request_detail_id, allocation_class_id, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, allocation_request_detail_id, allocation_class_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'allocationClass' => array(self::BELONGS_TO, 'AllocationClass', 'allocation_class_id'),
			'allocationRequestDetail' => array(self::BELONGS_TO, 'AllocationRequestDetail', 'allocation_request_detail_id'),
			'classAttendanceDetails' => array(self::HAS_MANY, 'ClassAttendanceDetail', 'allocation_schedule_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'allocation_request_detail_id' => 'Allocation Request Detail',
			'allocation_class_id' => 'Allocation Class',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.allocation_request_detail_id', $this->allocation_request_detail_id);
		$criteria->compare('t.allocation_class_id', $this->allocation_class_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
