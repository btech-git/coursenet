<?php

/**
 * @property integer $id
 * @property string $code
 * @property string $name
 * @property string $price
 * @property integer $number_of_student
 * @property string $file_extension
 * @property string $description
 * @property string $note
 * @property integer $material_id
 * @property integer $shift_package_id
 * @property integer $is_inactive
 *
 * @property AllocationRequest[] $allocationRequests
 * @property Material $material
 * @property ShiftPackage $shiftPackage
 */
class PromotionBase extends ActiveRecord
{
	//custom property
	public $file;
	
	public function tableName()
	{
		return 'tblcn_promotion';
	}

	public function rules()
	{
		return array(
			array('code, name, number_of_student, file_extension, description, material_id, shift_package_id', 'required'),
			array('number_of_student, material_id, shift_package_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('code, file_extension', 'length', 'max'=>60),
			array('file', 'file', 'types' => 'jpg, gif, png', 'maxSize' => 1024 * 1024 * 10, 'allowEmpty' => false,
				'wrongType' => 'Please upload only images in the format jpg, gif, png', 'on' => 'insert',
				'tooLarge' => 'The file was larger than 10MB. Please upload a smaller file.', 'on' => 'insert'),
			array('name', 'length', 'max'=>60),
			array('price', 'length', 'max'=>18),
			array('note', 'safe'),
			// The following rule is used by search().
			array('id, code, name, price, number_of_student, file_extension, description, note, material_id, shift_package_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'allocationRequests' => array(self::HAS_MANY, 'AllocationRequest', 'promotion_id'),
			'material' => array(self::BELONGS_TO, 'Material', 'material_id'),
			'shiftPackage' => array(self::BELONGS_TO, 'ShiftPackage', 'shift_package_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'code' => 'Code',
			'name' => 'Name',
			'price' => 'Price',
			'number_of_student' => 'Number Of Student',
			'file_extension' => 'File Extension',
			'description' => 'Description',
			'note' => 'Note',
			'material_id' => 'Material',
			'shift_package_id' => 'Shift Package',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.code', $this->code, true);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.price', $this->price, true);
		$criteria->compare('t.number_of_student', $this->number_of_student);
		$criteria->compare('t.file_extension', $this->file_extension, true);
		$criteria->compare('t.description', $this->description, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.material_id', $this->material_id);
		$criteria->compare('t.shift_package_id', $this->shift_package_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
