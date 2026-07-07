<?php

/**
 * @property integer $id
 * @property string $subject
 * @property integer $class_number
 * @property integer $schedule_package_id
 * @property integer $is_inactive
 *
 * @property SchedulePackage $schedulePackage
 */
class SchedulePackageSubjectBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblcn_schedule_package_subject';
	}

	public function rules()
	{
		return array(
			array('subject, schedule_package_id', 'required'),
			array('class_number, schedule_package_id, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, subject, class_number, schedule_package_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'schedulePackage' => array(self::BELONGS_TO, 'SchedulePackage', 'schedule_package_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'subject' => 'Subject',
			'class_number' => 'Class Number',
			'schedule_package_id' => 'Schedule Package',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.subject', $this->subject, true);
		$criteria->compare('t.class_number', $this->class_number);
		$criteria->compare('t.schedule_package_id', $this->schedule_package_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
