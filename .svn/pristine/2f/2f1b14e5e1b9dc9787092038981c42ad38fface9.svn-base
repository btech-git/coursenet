<?php

class FacilitiesController extends CrudController
{
	public $layout = '/adminLayout/column2';

	public function filters()
	{
		return array(
//			'accessControl',
		);
	}

	public function accessRules()
	{
		return array(
			array('allow',
				'actions'=>array('index', 'view'),
				'users'=>array('*'),
			),
			array('allow',
				'actions'=>array('create', 'update'),
				'users'=>array('@'),
			),
			array('allow',
				'actions'=>array('admin', 'delete'),
				'users'=>array('admin'),
			),
			array('deny',
				'users'=>array('*'),
			),
		);
	}
	
	public function saveImageFile($model)
	{
		if ($model->file)
		{
			//$originalPath = dirname(Yii::app()->request->scriptFile) . '/images/facilities/' . $model->id . $model->file_extension;
			$originalPath = dirname(Yii::app()->request->scriptFile) . '/images/facilities/' .$model->file_extension;
			$model->file->saveAs($originalPath);

			require_once( dirname(Yii::app()->request->scriptFile) . '/protected/extensions/phpthumb/ThumbLib.inc.php' );

			$image = PhpThumbFactory::create($originalPath);
			$image->resize(1024, 768)->save($originalPath);
		}
	}

	public function actionView($id)
	{
		$this->render('view', array(
			'model'=>$this->loadModel($id),
		));
	}

	public function actionCreate()
	{
		$model = new Facilities;

		if (isset($_POST['Facilities']))
		{
			$model->attributes = $_POST['Facilities'];
			$fileName = CUploadedFile::getInstanceByName('file');
            $model->file = $fileName;
			//$model->file_extension = substr($fileName, strpos($fileName, '.'));
			$model->file_extension = $fileName;
			if ($model->save())
			{
				$this->saveImageFile($model);
				$this->redirect(array('view', 'id'=>$model->id));
			}
		}

		$this->render('create', array(
			'model'=>$model,
		));
	}

	public function actionUpdate($id)
	{
		$model = $this->loadModel($id);

		if (isset($_POST['Facilities']))
		{
			$model->attributes = $_POST['Facilities'];
			$fileName = CUploadedFile::getInstanceByName('file');
   
			if ($fileName != null)
			{
				$model->file = $fileName;
				//$model->file_extension = substr($fileName, strpos($fileName, '.'));
				$model->file_extension = $fileName;
			}
			if ($model->save())
			{
				$this->saveImageFile($model);
				$this->redirect(array('view', 'id'=>$model->id));
			}
		}

		$this->render('update', array(
			'model'=>$model,
		));
	}

	public function actionDelete($id)
	{
		if (Yii::app()->request->isPostRequest)
		{
			$this->loadModel($id)->delete();

			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}

	public function actionIndex()
	{
		$dataProvider = new CActiveDataProvider('Facilities');
		$this->render('index', array(
			'dataProvider'=>$dataProvider,
		));
	}

	public function actionAdmin()
	{
		$model = new Facilities('search');
		$model->unsetAttributes();
		if (isset($_GET['Facilities']))
			$model->attributes = $_GET['Facilities'];

		$this->render('admin', array(
			'model'=>$model,
		));
	}

	public function loadModel($id)
	{
		$model = Facilities::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
}
