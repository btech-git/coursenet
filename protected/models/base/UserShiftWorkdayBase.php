<?php

/**
 * @property integer $id
 * @property integer $user_id
 * @property integer $shift_id
 * @property integer $is_monday
 * @property integer $is_tuesday
 * @property integer $is_wednesday
 * @property integer $is_thursday
 * @property integer $is_friday
 * @property integer $is_saturday
 * @property integer $is_sunday
 * @property integer $is_inactive
 *
 * @property UserShiftWorkday $shift
 * @property UserShiftWorkday[] $userShiftWorkdays
 * @property User $user
 */
class UserShiftWorkdayBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblcn_user_shift_workday';
	}

	public function rules()
	{
		return array(
			array('user_id, shift_id', 'required'),
			array('user_id, shift_id, is_monday, is_tuesday, is_wednesday, is_thursday, is_friday, is_saturday, is_sunday, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, user_id, shift_id, is_monday, is_tuesday, is_wednesday, is_thursday, is_friday, is_saturday, is_sunday, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'shift' => array(self::BELONGS_TO, 'UserShiftWorkday', 'shift_id'),
			'userShiftWorkdays' => array(self::HAS_MANY, 'UserShiftWorkday', 'shift_id'),
			'user' => array(self::BELONGS_TO, 'User', 'user_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'user_id' => 'User',
			'shift_id' => 'Shift',
			'is_monday' => 'Is Monday',
			'is_tuesday' => 'Is Tuesday',
			'is_wednesday' => 'Is Wednesday',
			'is_thursday' => 'Is Thursday',
			'is_friday' => 'Is Friday',
			'is_saturday' => 'Is Saturday',
			'is_sunday' => 'Is Sunday',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.user_id', $this->user_id);
		$criteria->compare('t.shift_id', $this->shift_id);
		$criteria->compare('t.is_monday', $this->is_monday);
		$criteria->compare('t.is_tuesday', $this->is_tuesday);
		$criteria->compare('t.is_wednesday', $this->is_wednesday);
		$criteria->compare('t.is_thursday', $this->is_thursday);
		$criteria->compare('t.is_friday', $this->is_friday);
		$criteria->compare('t.is_saturday', $this->is_saturday);
		$criteria->compare('t.is_sunday', $this->is_sunday);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
