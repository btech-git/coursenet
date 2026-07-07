<?php

/**
 * @property integer $id
 * @property integer $user_id
 * @property string $unit_price
 * @property integer $allocation_request_id
 * @property integer $is_paid
 * @property integer $is_inactive
 *
 * @property AllocationClassRequest[] $allocationClassRequests
 * @property User $user
 * @property AllocationRequest $allocationRequest
 * @property AllocationSchedule[] $allocationSchedules
 * @property PaymentHeader[] $paymentHeaders
 */
class AllocationRequestDetailBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblcn_allocation_request_detail';
	}

	public function rules()
	{
		return array(
			array('user_id, allocation_request_id', 'required'),
			array('user_id, allocation_request_id, is_paid, is_inactive', 'numerical', 'integerOnly'=>true),
			array('unit_price', 'length', 'max'=>18),
			// The following rule is used by search().
			array('id, user_id, unit_price, allocation_request_id, is_paid, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'allocationClassRequests' => array(self::HAS_MANY, 'AllocationClassRequest', 'allocation_request_detail_id'),
			'user' => array(self::BELONGS_TO, 'User', 'user_id'),
			'allocationRequest' => array(self::BELONGS_TO, 'AllocationRequest', 'allocation_request_id'),
			'allocationSchedules' => array(self::HAS_MANY, 'AllocationSchedule', 'allocation_request_detail_id'),
			'paymentHeaders' => array(self::HAS_MANY, 'PaymentHeader', 'allocation_request_detail_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'user_id' => 'User',
			'unit_price' => 'Unit Price',
			'allocation_request_id' => 'Allocation Request',
			'is_paid' => 'Is Paid',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.user_id', $this->user_id);
		$criteria->compare('t.unit_price', $this->unit_price, true);
		$criteria->compare('t.allocation_request_id', $this->allocation_request_id);
		$criteria->compare('t.is_paid', $this->is_paid);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
