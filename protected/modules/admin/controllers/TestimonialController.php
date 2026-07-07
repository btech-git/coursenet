<?php

class TestimonialController extends CrudController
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

	public function actionView($id)
	{
		$this->render('view', array(
			'model'=>$this->loadModel($id),
		));
	}

	public function actionCreate()
	{
		$model = new Testimonial;

		$user = Search::bind(new User(), isset($_GET['User']) ? $_GET['User'] : '');
		$user->fullName = isset($_GET['User']['fullName']) ? $_GET['User']['fullName'] : '';
		$userDataProvider = $user->searchForTestimony();
		
		if (isset($_POST['Testimonial']))
		{
			$model->attributes = $_POST['Testimonial'];
			$model->updated_time = date('Y-m-d HH:mm:ss');
			if ($model->save())
				$this->redirect(array('view', 'id'=>$model->id));
		}

		$this->render('create', array(
			'model'=>$model,
			'user' => $user,
			'userDataProvider' => $userDataProvider
		));
	}

	public function actionUpdate($id)
	{
		$model = $this->loadModel($id);

		$user = Search::bind(new User(), isset($_GET['User']) ? $_GET['User'] : '');
		$user->fullName = isset($_GET['User']['fullName']) ? $_GET['User']['fullName'] : '';
		$userDataProvider = $user->searchForTestimony();
		
		if (isset($_POST['Testimonial']))
		{
			$model->attributes = $_POST['Testimonial'];
			if ($model->save())
				$this->redirect(array('view', 'id'=>$model->id));
		}

		$this->render('update', array(
			'model'=>$model,
			'user' => $user,
			'userDataProvider' => $userDataProvider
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
		$dataProvider = new CActiveDataProvider('Testimonial');
		$this->render('index', array(
			'dataProvider'=>$dataProvider,
		));
	}

	public function actionAdmin()
	{
		$model = new Testimonial('search');
		$model->unsetAttributes();
		if (isset($_GET['Testimonial']))
			$model->attributes = $_GET['Testimonial'];

		$this->render('admin', array(
			'model'=>$model,
		));
	}

	public function loadModel($id)
	{
		$model = Testimonial::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
	
	public function actionAjaxJsonUser()
	{
		$user = User::model()->findByPk($_POST['Testimonial']['user_id']);
		
		$object = array(
			'fullName' => CHtml::encode(CHtml::value($user, 'information.full_name')),
			'email' => CHtml::encode(CHtml::value($user, 'email'))
		);
		
		echo CJSON::encode($object);
	}
}
