<?php

/**
 * @property integer $id
 * @property string $title
 * @property string $description
 * @property string $file_extension
 * @property string $updated_time
 * @property integer $user_id
 * @property integer $journal_category_id
 * @property integer $is_inactive
 *
 * @property User $user
 * @property JournalCategory $journalCategory
 */
class JournalBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblcn_journal';
	}

	public function rules()
	{
		return array(
			array('title, description, user_id, journal_category_id', 'required'),
			array('user_id, journal_category_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('title', 'length', 'max'=>100),
			array('file_extension', 'length', 'max'=>60),
			array('updated_time', 'safe'),
			// The following rule is used by search().
			array('id, title, description, file_extension, updated_time, user_id, journal_category_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'user' => array(self::BELONGS_TO, 'User', 'user_id'),
			'journalCategory' => array(self::BELONGS_TO, 'JournalCategory', 'journal_category_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'title' => 'Title',
			'description' => 'Description',
			'file_extension' => 'File Extension',
			'updated_time' => 'Updated Time',
			'user_id' => 'User',
			'journal_category_id' => 'Journal Category',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.title', $this->title, true);
		$criteria->compare('t.description', $this->description, true);
		$criteria->compare('t.file_extension', $this->file_extension, true);
		$criteria->compare('t.updated_time', $this->updated_time, true);
		$criteria->compare('t.user_id', $this->user_id);
		$criteria->compare('t.journal_category_id', $this->journal_category_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
