<?php

/**
 * @property integer $id
 * @property string $name
 * @property string $position
 * @property string $file_extension
 * @property string $description
 * @property integer $is_inactive
 */
class BoardOfDirectorBase extends ActiveRecord
{
	//custom property
	public $file;
	
	public function tableName()
	{
		return 'tblcn_board_of_director';
	}

	public function rules()
	{
		return array(
			array('name, position', 'required'),
			array('is_inactive', 'numerical', 'integerOnly'=>true),
			array('name, position', 'length', 'max'=>50),
//			array('file_extension', 'length', 'max'=>200),
			array('file_extension', 'safe'),
			array('file', 'file', 'types' => 'jpg, gif, png', 'maxSize' => 1024 * 1024 * 10, 'allowEmpty' => true,
				'wrongType' => 'Please upload only images in the format jpg, gif, png', 'on' => 'insert',
				'tooLarge' => 'The file was larger than 10MB. Please upload a smaller file.', 'on' => 'insert'),
			array('description', 'safe'),
			// The following rule is used by search().
			array('id, name, position, file_extension, description, is_inactive', 'safe', 'on'=>'search'),
//			array('file_extension', 'file','types'=>'jpg, gif, png', 'allowEmpty'=>true)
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
			'position' => 'Position',
			'file_extension' => 'File Extension',
			'description' => 'Description',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.position', $this->position, true);
		$criteria->compare('t.file_extension', $this->file_extension, true);
		$criteria->compare('t.description', $this->description, true);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
