<?php

/**
 * @property integer $id
 * @property string $updated_time
 * @property string $company
 * @property string $description
 * @property integer $user_id
 * @property integer $is_inactive
 *
 * @property User $user
 */
class TestimonialBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblcn_testimonial';
	}

	public function rules()
	{
		return array(
			array('updated_time, description, user_id', 'required'),
			array('user_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('company', 'length', 'max'=>60),
			array('description', 'length', 'max'=>100),
			// The following rule is used by search().
			array('id, updated_time, company, description, user_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'user' => array(self::BELONGS_TO, 'User', 'user_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'updated_time' => 'Updated Time',
			'company' => 'Company',
			'description' => 'Description',
			'user_id' => 'User',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.updated_time', $this->updated_time, true);
		$criteria->compare('t.company', $this->company, true);
		$criteria->compare('t.description', $this->description, true);
		$criteria->compare('t.user_id', $this->user_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
