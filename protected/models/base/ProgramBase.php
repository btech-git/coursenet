<?php

/**
 * @property integer $id
 * @property string $name
 * @property string $price
 * @property string $note
 * @property string $description
 * @property string $curriculum
 * @property string $file_extension
 * @property integer $is_inactive
 */
class ProgramBase extends ActiveRecord
{
	//custom property
	public $file;
	
	public function tableName()
	{
		return 'tblcn_program';
	}

	public function rules()
	{
		return array(
			array('name', 'required'),
			array('is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>60),
			array('price', 'length', 'max'=>18),
			array('note', 'length', 'max'=>100),
			array('file_extension', 'length', 'max'=>60),
			array('file', 'file', 'types' => 'jpg, gif, png', 'maxSize' => 1024 * 1024 * 10, 'allowEmpty' => false,
				'wrongType' => 'Please upload only images in the format jpg, gif, png', 'on' => 'insert',
				'tooLarge' => 'The file was larger than 10MB. Please upload a smaller file.', 'on' => 'insert'),
			array('description, curriculum', 'safe'),
			// The following rule is used by search().
			array('id, name, price, note, description, curriculum, file_extension, is_inactive', 'safe', 'on'=>'search'),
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
			'price' => 'Price',
			'note' => 'Note',
			'description' => 'Description',
			'curriculum' => 'Curriculum',
			'file_extension' => 'File Extension',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.price', $this->price, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.description', $this->description, true);
		$criteria->compare('t.curriculum', $this->curriculum, true);
		$criteria->compare('t.file_extension', $this->file_extension, true);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
