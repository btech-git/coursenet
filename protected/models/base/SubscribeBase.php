<?php

/**
 * @property integer $id
 * @property string $name
 * @property string $email
 * @property integer $is_inactive
 */
class SubscribeBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblcn_subscribe';
	}

	public function rules()
	{
		return array(
			array('name, email', 'required'),
			array('email', 'email'),
			array('is_inactive', 'numerical', 'integerOnly'=>true),
			array('name, email', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, name, email, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'email' => 'Email',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.email', $this->email, true);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
