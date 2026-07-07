<?php

class PublicModule extends CWebModule
{
	public function init()
	{
		$this->setImport(array(
			'public.models.*',
			'public.components.*',
		));
		
		parent::init();
		Yii::app()->setComponents(array(
				'errorHandler'=>array(
						'errorAction'=>'public/default/error',
				),
				'user'=>array(
						'class'=>'CWebUser',
						'stateKeyPrefix'=>'public',
						'loginUrl'=>Yii::app()->createUrl('public/default/login'),
				),
		));
	}

	public function beforeControllerAction($controller, $action)
	{
		if (parent::beforeControllerAction($controller, $action))
			return true;
		else
			return false;
	}
}
