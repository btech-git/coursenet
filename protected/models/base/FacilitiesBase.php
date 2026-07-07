<?php

/**
 * @property integer $id
 * @property string $name
 * @property string $description
 * @property string $file_extension
 * @property integer $is_inactive
 */
class FacilitiesBase extends ActiveRecord
{
	//custom property
	public $file;
	
	public function tableName()
	{
		return 'tblcn_facilities';
	}

	public function rules()
	{
		return array(
			array('name', 'required'),
			array('is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>60),
			array('file_extension', 'length', 'max'=>60),
			array('file', 'file', 'types' => 'jpg, gif, png', 'maxSize' => 1024 * 1024 * 10, 'allowEmpty' => false,
				'wrongType' => 'Please upload only images in the format jpg, gif, png', 'on' => 'insert',
				'tooLarge' => 'The file was larger than 10MB. Please upload a smaller file.', 'on' => 'insert'),
			array('description', 'safe'),
			// The following rule is used by search().
			array('id, name, description, file_extension, is_inactive', 'safe', 'on'=>'search'),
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
			'description' => 'Description',
			'file_extension' => 'File Extension',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.description', $this->description, true);
		$criteria->compare('t.file_extension', $this->file_extension, true);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
