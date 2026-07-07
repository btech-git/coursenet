<?php

/**
 * @property integer $id
 * @property string $code
 * @property string $name
 * @property integer $is_inactive
 *
 * @property ShiftPackage[] $shiftPackages
 */
class ShiftPackageCategoryBase extends CActiveRecord
{
	public function tableName()
	{
		return 'tblcn_shift_package_category';
	}

	public function rules()
	{
		return array(
			array('name', 'required'),
			array('is_inactive', 'numerical', 'integerOnly'=>true),
			array('code', 'length', 'max'=>20),
			array('name', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, code, name, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'shiftPackages' => array(self::HAS_MANY, 'ShiftPackage', 'shift_package_category_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'code' => 'Code',
			'name' => 'Name',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.code', $this->code, true);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
