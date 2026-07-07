<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property integer $schedule_package_shift_id_main
 * @property integer $schedule_package_shift_id_alternative
 * @property integer $promotion_id
 * @property integer $is_approved
 * @property integer $is_installment
 * @property integer $is_inactive
 *
 * @property SchedulePackageShift $schedulePackageShiftIdAlternative
 * @property Promotion $promotion
 * @property SchedulePackageShift $schedulePackageShiftIdMain
 * @property AllocationRequestDetail[] $allocationRequestDetails
 */
class AllocationRequestBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblcn_allocation_request';
	}

	public function rules()
	{
		return array(
			array('date, schedule_package_shift_id_main', 'required'),
			array('cn_ordinal, cn_month, cn_year, schedule_package_shift_id_main, schedule_package_shift_id_alternative, promotion_id, is_approved, is_installment, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, schedule_package_shift_id_main, schedule_package_shift_id_alternative, promotion_id, is_approved, is_installment, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'schedulePackageShiftIdAlternative' => array(self::BELONGS_TO, 'SchedulePackageShift', 'schedule_package_shift_id_alternative'),
			'promotion' => array(self::BELONGS_TO, 'Promotion', 'promotion_id'),
			'schedulePackageShiftIdMain' => array(self::BELONGS_TO, 'SchedulePackageShift', 'schedule_package_shift_id_main'),
			'allocationRequestDetails' => array(self::HAS_MANY, 'AllocationRequestDetail', 'allocation_request_id'),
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
			'schedule_package_shift_id_main' => 'Schedule Package Shift Id Main',
			'schedule_package_shift_id_alternative' => 'Schedule Package Shift Id Alternative',
			'promotion_id' => 'Promotion',
			'is_approved' => 'Is Approved',
			'is_installment' => 'Is Installment',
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
		$criteria->compare('t.schedule_package_shift_id_main', $this->schedule_package_shift_id_main);
		$criteria->compare('t.schedule_package_shift_id_alternative', $this->schedule_package_shift_id_alternative);
		$criteria->compare('t.promotion_id', $this->promotion_id);
		$criteria->compare('t.is_approved', $this->is_approved);
		$criteria->compare('t.is_installment', $this->is_installment);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
