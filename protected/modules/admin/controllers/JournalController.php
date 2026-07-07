<?php

class JournalController extends Controller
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
	
	public function saveImageFile($model)
	{
		if ($model->file)
		{
			//$originalPath = dirname(Yii::app()->request->scriptFile) . '/images/uploaded/journal/' . $model->id . $model->file_extension;
			$originalPath = dirname(Yii::app()->request->scriptFile) . '/images/uploaded/journal/' . $model->file_extension;
			$model->file->saveAs($originalPath);

			require_once( dirname(Yii::app()->request->scriptFile) . '/protected/extensions/phpthumb/ThumbLib.inc.php' );

			$image = PhpThumbFactory::create($originalPath);
			$image->resize(600, 600)->save($originalPath);
		}
	}
	
	/**
	 * Displays a particular model.
	 * @param integer $id the ID of the model to be displayed
	 */
	public function actionView($id)
	{
		$this->render('view',array(
			'model'=>$this->loadModel($id),
		));
	}

	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionCreate()
	{
		$model=new Journal;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Journal']))
		{
			$model->attributes=$_POST['Journal'];
			$model->updated_time = date(DATE_ATOM);
			$model->user_id = 1;
			
			$fileName = CUploadedFile::getInstanceByName('file');
            $model->file = $fileName;
			//$model->file_extension = substr($fileName, strpos($fileName, '.'));
			$model->file_extension = $fileName;
			
			if($model->save())
			{
				$this->saveImageFile($model);
				$this->redirect(array('view','id'=>$model->id));
			}
		}

		$this->render('create',array(
			'model'=>$model,
		));
	}

	/**
	 * Updates a particular model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id the ID of the model to be updated
	 */
	public function actionUpdate($id)
	{
		$model=$this->loadModel($id);

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Journal']))
		{
			$model->attributes=$_POST['Journal'];
			$model->updated_time = date(DATE_ATOM);
			$model->user_id = 1;
			
			$fileName = CUploadedFile::getInstanceByName('file');
			if ($fileName != null)
			{
				$model->file = $fileName;
				$model->file_extension = $fileName;
				//$model->file_extension = substr($fileName, strpos($fileName, '.'));
			}
           
			if($model->save())
			{
				$this->saveImageFile($model);
				$this->redirect(array('view','id'=>$model->id));
			}
		}

		$this->render('update',array(
			'model'=>$model,
		));
	}

	/**
	 * Deletes a particular model.
	 * If deletion is successful, the browser will be redirected to the 'admin' page.
	 * @param integer $id the ID of the model to be deleted
	 */
	public function actionDelete($id)
	{
		$this->loadModel($id)->delete();

		// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
		if(!isset($_GET['ajax']))
			$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
	}

	/**
	 * Lists all models.
	 */
	public function actionIndex()
	{
		$dataProvider=new CActiveDataProvider('Journal');
		$this->render('index',array(
			'dataProvider'=>$dataProvider,
		));
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model=new Journal('search');
		$model->unsetAttributes();  // clear any default values
		
		if(isset($_GET['Journal']))
			$model->attributes=$_GET['Journal'];
		
//		$model->shortDesc= implode(" ", array_splice(explode(" ", $model->description), 0, 30));
				
		$categoryId = (isset($_GET['CategoryId'])) ? $_GET['CategoryId'] : '';
		
		$dataProvider = $model->search();
		$dataProvider->criteria->with = array(
			'journalCategory:resetScope',
		);
		
		$dataProvider->criteria->compare('journal_category_id', $categoryId);
		
		$this->render('admin',array(
			'model'=>$model,
			'categoryId' => $categoryId,
			'dataProvider' => $dataProvider,
		));
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return Journal the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=Journal::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param Journal $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='journal-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
	
	public function actionSendEmail($id)
	{
		$journal = $this->loadModel($id);
		
		$subscribers = Subscribe::model()->findAll();
		
		$headers = "Content-type: text/html;charset=iso-8859-1\r\nFrom: ".Yii::app()->params['adminEmail']."\r\nReply-To: ".Yii::app()->params['adminEmail'];
		$message = CHtml::openTag('html') . CHtml::openTag('body') .
							
					CHtml::encode($journal->title).
					CHtml::tag('br').
					
					CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy | HH:mm:ss", $journal->updated_time)).
					CHtml::tag('br').CHtml::tag('br').
					
					'<img src="'.CHtml::encode('http://bloomingtech.com/coursenet/images/uploaded/journal/'.$journal->file_extension).'" >'.
		
					CHtml::tag('br').CHtml::tag('br').
			
					nl2br(CHtml::value($journal, 'description')).
					CHtml::tag('br').
					
					CHtml::closeTag('body') . CHtml::closeTag('html');
					
		
		foreach ($subscribers as $subscriber)
		{
				mail($subscriber->email, 'New Journal : '.$journal->title, $message, $headers);
		}

		
		
		$this->render('view',array(
			'model'=>$journal,
		));

		
	}
}
