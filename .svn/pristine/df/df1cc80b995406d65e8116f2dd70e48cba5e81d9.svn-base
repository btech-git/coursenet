<?php

/**
 * @property integer $id
 * @property string $name
 * @property integer $capacity
 * @property integer $is_inactive
 *
 * @property AllocationClass[] $allocationClasses
 */
class RoomBase extends CActiveRecord
{
	public function tableName()
	{
		return 'tblcn_room';
	}

	public function rules()
	{
		return array(
			array('name', 'required'),
			array('capacity, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, name, capacity, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'allocationClasses' => array(self::HAS_MANY, 'AllocationClass', 'room_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'capacity' => 'Capacity',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.capacity', $this->capacity);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
