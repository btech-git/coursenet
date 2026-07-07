<?php

class MaterialComponent extends CController
{
	public $material;		
	public $subjects;		
	
	
	public function __construct($material, array $subjects)
	{
		$this->material = $material;
		$this->subjects = $subjects;
	
	}
	
	public function validateDetailsCount()
	{
		$valid = true;
		if (count($this->subjects) == 0 /*&& count($this->productColorSizes) === 0*/)
		{
			$valid = false;
			$this->material->addError('error', 'Form tidak ada data untuk insert database. Minimal satu data detail untuk melakukan penyimpanan.');
		}
		
		return $valid;
	}
    	
	public function validate()
	{
		$valid = $this->material->validate();
		
		if (!$valid)
			$this->material->addError('error', 'Header Error');

		$materials = Material::model()->findAllByAttributes(array('code' =>$this->material->code ));
		
		if($materials)
		{
			$valid = false;
			$this->material->addError('error', 'Code already exists');
		}	
		
		
//check product
		
		
//		$valid = $this->validateDetailsCount() && $valid;						//check whether one detail exists
//		if (!$valid)
//			$this->material->addError('error', 'Count Error');
//		
		foreach ($this->subjects as $subject)							//check productColor
		{
			$fields = array('subject');
			$valid = $subject->validate($fields) && $valid;
			if (!$valid)
			{
				$this->material->addError('error', 'Color Error');
				break;
			}
		}
		
		
		return $valid;
	}
	
	public function flush()
    {
        $valid = $this->material->save(false);
		

			foreach ($this->subjects as $subject)
			{
				if ($subject->isNewRecord)
					$subject->material_id = $this->material->id;

	
				$valid = $subject->save(false) && $valid;
			}


		return $valid;
    }
	
    public function save($dbConnection)
    {
        $dbTransaction = $dbConnection->beginTransaction();
		try
		{
			$valid = $this->validate();
			if ($valid)
			{
				$valid = $this->flush() && $valid;
				if ($valid)
					$dbTransaction->commit();
				else
				{
					$dbTransaction->rollback();
					$this->material->addError('error', 'Flush Error');
					$valid = false;
				}
			}
			else
			{
				$dbTransaction->rollback();
				$this->material->addError('error', 'Validate Error');
				$valid = FALSE;
			}
		}
		catch (Exception $e)
		{
			$dbTransaction->rollback();
			$this->material->addError('error', 'Exception Error');
			$valid = false;
		}

        return $valid;
    }
}