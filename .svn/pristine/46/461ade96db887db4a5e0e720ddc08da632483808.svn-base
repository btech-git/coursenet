<?php

class MaterialController extends Controller
{
	/**
	 * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
	 * using two-column layout. See 'protected/views/layouts/column2.php'.
	 */
	public $layout='/adminLayout/column2';

	/**
	 * @return array action filters
	 */
	public function filters()
	{
		return array(
//			'accessControl', // perform access control for CRUD operations
//			'postOnly + delete', // we only allow deletion via POST request
		);
	}

	/**
	 * Specifies the access control rules.
	 * This method is used by the 'accessControl' filter.
	 * @return array access control rules
	 */
	public function accessRules()
	{
		return array(
			array('allow',  // allow all users to perform 'index' and 'view' actions
				'actions'=>array('index','view'),
				'users'=>array('*'),
			),
			array('allow', // allow authenticated user to perform 'create' and 'update' actions
				'actions'=>array('create','update'),
				'users'=>array('@'),
			),
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions'=>array('admin','delete'),
				'users'=>array('admin'),
			),
			array('deny',  // deny all users
				'users'=>array('*'),
			),
		);
	}

	/**
	 * Displays a particular model.
	 * @param integer $id the ID of the model to be displayed
	 */
	public function actionView($id)
	{
		$model = $this->loadModel($id);
		$items = MaterialGallery::model()->searchByMaterial($id);
		
		$this->render('view',array(
			'model'=>$model,
			'items' => $items,
		));
	}

	public function saveImageFile($model)
	{
		if ($model->file)
		{
			//$originalPath = dirname(Yii::app()->request->scriptFile) . '/images/material/' . $model->id . $model->file_extension;
			$originalPath = dirname(Yii::app()->request->scriptFile) . '/images/material/' . $model->file_extension;
			$model->file->saveAs($originalPath);

			require_once( dirname(Yii::app()->request->scriptFile) . '/protected/extensions/phpthumb/ThumbLib.inc.php' );

			$image = PhpThumbFactory::create($originalPath);
			$image->resize(1024, 768)->save($originalPath);
		}
	}
	
	
	
	public function actionCreate()
	{
		$materialComponent = $this->instantiate(null);

		if (isset($_POST['Submit']))
		{
			$this->loadState($materialComponent);
			
			$fileName = CUploadedFile::getInstanceByName('file');
			$materialComponent->material->file = $fileName;
			$materialComponent->material->file_extension = $fileName;
			//$materialComponent->material->file_extension = substr($fileName, strpos($fileName, '.'));
			
			if ($materialComponent->save(Yii::app()->db))
			{
				$this->saveImageFile($materialComponent->material);
				$this->redirect(array('view','id'=>$materialComponent->material->id));
			}
		}


		$this->render('create',array(
			'materialComponent'=>$materialComponent,
		));
	}


	public function actionUpdate($id)
	{
		$materialComponent = $this->instantiate($id);

		
		if(isset($_POST['Submit']))
		{
			$this->loadState($materialComponent);
			$fileName = CUploadedFile::getInstanceByName('file');
			
			if ($fileName != null)
			{
				$materialComponent->material->file = $fileName;
				$materialComponent->material->file_extension = $fileName;
				//$materialComponent->material->file_extension = substr($fileName, strpos($fileName, '.'));
			}
			
			if ($materialComponent->save(Yii::app()->db))
			{
				$this->saveImageFile($materialComponent->material);
				$this->redirect(array('view','id'=>$materialComponent->material->id));
			}
		}

		$this->render('update',array(
			'materialComponent'=>$materialComponent,
		));
	}

	
	public function actionDelete($id)
	{
		$this->loadModel($id)->delete();

		// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
		if(!isset($_GET['ajax']))
			$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
	}


	
	public function actionDeleteGallery($id)
	{
		if (Yii::app()->request->isPostRequest)
		{
			$model=$this->loadModelGallery($id);
			$model->delete();

			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('view', 'id' => $model->program_id));
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}
	
	public function actionIndex()
	{
		$dataProvider=new CActiveDataProvider('Material');
		$this->render('index',array(
			'dataProvider'=>$dataProvider,
		));
	}


	public function actionAdmin()
	{
		$model=new Material('search');
		$model->unsetAttributes();  // clear any default values
		if(isset($_GET['Material']))
			$model->attributes=$_GET['Material'];

		$this->render('admin',array(
			'model'=>$model,
		));
	}


	public function loadModel($id)
	{
		$model=Material::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}
	
	public function instantiate($id)
	{
		if (empty($id))
			$model = new MaterialComponent(new Material(), array());
		else
		{
			$material = $this->loadModel($id);
			$model = new MaterialComponent($material, array());
		}
		
		return $model;
	}

	
	public function loadState($materialComponent)
	{		
		if (isset($_POST['Material']))											//assign Product header attributes
			$materialComponent->material->attributes = $_POST['Material'];
		
//		if (isset($_POST['MaterialSubject']))										//assign ProductColor atttributes
//        {
//            foreach ($_POST['MaterialSubject'] as $i => $item)
//            {
//                if (isset($materialComponent->subjects[$i]))
//                    $materialComponent->subjects[$i]->attributes = $item;
//                else
//                {
//                    $subject = new MaterialSubject();
//                    $subject->attributes = $item;
//                    $materialComponent->subjects[] = $subject;
//                }
//            }
//            if (count($_POST['MaterialSubject']) < count($materialComponent->subjects))
//                array_splice($materialComponent->subjects, $i + 1);
//        }
//		else
			  $materialComponent->subjects = array();
		

	}
	
	public function actionAjaxAddDetail($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$materialComponent = $this->instantiate($id);
			$this->loadState($materialComponent);
			
			//$classNumber = count($materialComponent->subjects)+1;
			
			$materialSubject = new MaterialSubject();
			//$materialSubject->class_number = $classNumber;
			$materialComponent->subjects[] = $materialSubject;
			
			$this->renderPartial('_detail_subject', array(
				'materialComponent' => $materialComponent
			));
		}
	}
	
	public function actionAjaxHtmlRemoveDetail($id, $index)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$materialComponent = $this->instantiate($id);
			
			$this->loadState($materialComponent);

			array_splice($materialComponent->subjects, $index, 1);

			$this->renderPartial('_detail_subject', array(
				'materialComponent' => $materialComponent,
			));
		}
	}
	
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='material-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
	
	public function loadModelGallery($id)
	{
		$model = MaterialGallery::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
}
