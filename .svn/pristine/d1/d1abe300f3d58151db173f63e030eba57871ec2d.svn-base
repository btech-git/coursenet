<?php

/**
 * @property integer $id
 * @property string $file_extension
 * @property integer $category
 * @property integer $is_inactive
 */
class ContentImageBase extends ActiveRecord
{
	//custom property
	public $file;
	
	public function tableName()
	{
		return 'tblcn_content_image';
	}

	public function rules()
	{
		return array(
			array('file_extension', 'required'),
			array('category, is_inactive', 'numerical', 'integerOnly'=>true),
			array('file_extension', 'length', 'max'=>10),
			array('file', 'file', 'types' => 'jpg, gif, png', 'maxSize' => 1024 * 1024 * 10, 'allowEmpty' => false,
				'wrongType' => 'Please upload only images in the format jpg, gif, png', 'on' => 'insert',
				'tooLarge' => 'The file was larger than 10MB. Please upload a smaller file.', 'on' => 'insert'),
			// The following rule is used by search().
			array('id, file_extension, category, is_inactive', 'safe', 'on'=>'search'),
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
			'file_extension' => 'File Extension',
			'category' => 'Category',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.file_extension', $this->file_extension, true);
		$criteria->compare('t.category', $this->category);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
