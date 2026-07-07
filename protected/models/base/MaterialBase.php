<?php

/**
 * @property integer $id
 * @property string $code
 * @property string $name
 * @property integer $course_length
 * @property string $description
 * @property string $outline
 * @property string $selling_price
 * @property string $price
 * @property string $file_extension
 * @property integer $material_id
 * @property integer $is_inactive
 *
 * @property Material $material
 * @property Material[] $materials
 * @property MaterialGallery[] $materialGalleries
 * @property Promotion[] $promotions
 * @property SchedulePackage[] $schedulePackages
 * @property UserMaterial[] $userMaterials
 */
class MaterialBase extends ActiveRecord
{
	//custom property
	public $file;
	
	public function tableName()
	{
		return 'tblcn_material';
	}

	public function rules()
	{
		return array(
			array('name', 'required'),
			array('course_length, material_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('code, name', 'length', 'max'=>60),
			array('selling_price, price', 'length', 'max'=>18),
			array('file_extension', 'length', 'max'=>60),
			array('file', 'file', 'types' => 'jpg, gif, png', 'maxSize' => 1024 * 1024 * 10, 'allowEmpty' => true,
				'wrongType' => 'Please upload only images in the format jpg, gif, png', 'on' => 'insert',
				'tooLarge' => 'The file was larger than 10MB. Please upload a smaller file.', 'on' => 'insert'),
			array('description, outline', 'safe'),
			// The following rule is used by search().
			array('id, code, name, course_length, description, outline, selling_price, price, file_extension, material_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'material' => array(self::BELONGS_TO, 'Material', 'material_id'),
			'materials' => array(self::HAS_MANY, 'Material', 'material_id'),
			'materialGalleries' => array(self::HAS_MANY, 'MaterialGallery', 'material_id'),
			'promotions' => array(self::HAS_MANY, 'Promotion', 'material_id'),
			'schedulePackages' => array(self::HAS_MANY, 'SchedulePackage', 'material_id'),
			'userMaterials' => array(self::HAS_MANY, 'UserMaterial', 'material_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'code' => 'Code',
			'name' => 'Name',
			'course_length' => 'Course Length',
			'description' => 'Description',
			'outline' => 'Outline',
			'selling_price' => 'Selling Price',
			'price' => 'Price',
			'file_extension' => 'File Extension',
			'material_id' => 'Material',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.code', $this->code, true);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.course_length', $this->course_length);
		$criteria->compare('t.description', $this->description, true);
		$criteria->compare('t.outline', $this->outline, true);
		$criteria->compare('t.selling_price', $this->selling_price, true);
		$criteria->compare('t.price', $this->price, true);
		$criteria->compare('t.file_extension', $this->file_extension, true);
		$criteria->compare('t.material_id', $this->material_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
