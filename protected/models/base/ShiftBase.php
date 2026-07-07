<?php

/**
 * @property integer $id
 * @property string $name
 * @property string $description
 * @property integer $is_inactive
 *
 * @property ShiftPackage[] $shiftPackages
 */
class ShiftBase extends CActiveRecord
{
	public function tableName()
	{
		return 'tblcn_shift';
	}

	public function rules()
	{
		return array(
			array('name, description', 'required'),
			array('is_inactive', 'numerical', 'integerOnly'=>true),
			array('name, description', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, name, description, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'shiftPackages' => array(self::HAS_MANY, 'ShiftPackage', 'shift_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'description' => 'Description',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.description', $this->description, true);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
