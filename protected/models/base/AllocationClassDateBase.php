<?php

/**
 * @property integer $id
 * @property string $class_date
 * @property integer $class_shift_length
 * @property integer $allocation_class_id
 * @property integer $is_inactive
 *
 * @property AllocationClass $allocationClass
 */
class AllocationClassDateBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblcn_allocation_class_date';
	}

	public function rules()
	{
		return array(
			array('class_date, allocation_class_id', 'required'),
			array('class_shift_length, allocation_class_id, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, class_date, class_shift_length, allocation_class_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'allocationClass' => array(self::BELONGS_TO, 'AllocationClass', 'allocation_class_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'class_date' => 'Class Date',
			'class_shift_length' => 'Class Shift Length',
			'allocation_class_id' => 'Allocation Class',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.class_date', $this->class_date, true);
		$criteria->compare('t.class_shift_length', $this->class_shift_length);
		$criteria->compare('t.allocation_class_id', $this->allocation_class_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
