<?php

class DefaultController extends Controller
{
	public $layout = '/layout/publicMain';
	public $activePage='index';
	
	public function actions()
		{
			return array(
			// captcha action renders the CAPTCHA image displayed on the contact page
				'captcha'=>array(
				'class'=>'CCaptchaAction',
				'backColor'=>0xFFFFFF,
			),
		
		);
	}
	
	public function actionIndex()
	{
		$this->activePage = 'index';
		Yii::app()->session['activePage'] = $this->activePage;
		
		$content = Content::model()->findAll();
		$testimonials = Testimonial::model()->searchLatestTestimonial();
		$journals = Journal::model()->searchLatestJournal(4);
		$partners = Partner::model()->searchLatestPartner();
		$programs = Program::model()->searchLatestProgram(4);
		$ads = ContentImage::model()->findAll('category = 1');
				
		$this->render('index', array(
			'content' => $content,
			'testimonials'=> $testimonials,
			'journals' => $journals,
//			'model' => $model,
			'partners' => $partners,
			'programs' => $programs,
			'ads' => $ads,
			
		));
		
	
		
	}
	
	public function actionAbout()
	{
		$this->activePage = 'about';
		Yii::app()->session['activePage'] = $this->activePage;
		
		$data = BoardOfDirector::model()->findAll();
		$content = Content::model()->findAll();
		$facilities = Facilities::model()->findAll();
		
		$this->render('about', array(
			'data' => $data, 
			'content' => $content,
			'facilities' => $facilities,
			));
		
	}
	
	public function actionTraining()
	{
		$this->activePage = 'training';
		Yii::app()->session['activePage'] = $this->activePage;
		$this->render('training');
	}
	
	public function actionPartner()
	{
		$this->activePage = 'partner';
		Yii::app()->session['activePage'] = $this->activePage;
		$data = Partner::model()->findAll();
		$this->render('partner', array('data' => $data));
	}
	
	public function actionTestimonial()
	{
		$this->activePage = 'testimonial';
		Yii::app()->session['activePage'] = $this->activePage;
		
		$testimonial = Testimonial::model()->findAll();
		
		$this->render('testimonial', array(
			'testimonial'=> $testimonial,
		));
	}
	
	public function actionProgram()
	{
		$this->activePage = 'program';
		Yii::app()->session['activePage'] = $this->activePage;
		
		$program = Program::model()->findAll();
		
		
		$this->render('program', array(
			'program'=> $program,
			
		));
	}
	
	public function actionProgramDetail($id)
	{
		$this->activePage = 'program';
		Yii::app()->session['activePage'] = $this->activePage;
		
		$program = Program::model()->findByPk($id);
		$items = ProgramGallery::model()->searchByProgram($id);
		$ads = ContentImage::model()->findAll('category = 1');
		
		$this->render('program_detail', array(
			'program' => $program,
			'items' => $items,
			'ads' => $ads,
		));
	}
	
	public function actionJournal()
	{
		$this->activePage = 'journal';
		Yii::app()->session['activePage'] = $this->activePage;
		
		$journal = Journal::model()->searchLatestJournal(5);
		
//		$criteriaEvent = Journal::model()->searchByCategory(1);
//	
//		$totalEvent = Journal::model()->count($criteriaEvent);
//		$pageEvent = new CPagination($totalEvent);
//		$pageEvent->pageSize=6;
//		$pageEvent->applyLimit($criteriaEvent);
//		
//		$criteriaArticle = Journal::model()->searchByCategory(2);
//		
//		$totalArticle = Journal::model()->count($criteriaArticle);
//		$pageArticle = new CPagination($totalArticle);
//		$pageArticle->pageSize=6;
//		$pageArticle->applyLimit($criteriaArticle);
//					
//		$journalEvent = Journal::model()->findAll($criteriaEvent);
//		$journalArticle = Journal::model()->findAll($criteriaArticle);
		
		$criteriaJournal = Journal::model()->searchLatestJournalWithoutLimitCriteria();
		
		$total = Journal::model()->count($criteriaJournal);
		$page = new CPagination($total);
		$page->pageSize=6;
		$page->applyLimit($criteriaJournal);
		
	//$listJournal = Journal::model()->searchLatestJournalWithoutLimit();
		
		$listJournal = Journal::model()->findAll($criteriaJournal);
		
		$ads = ContentImage::model()->findAll('category = 2');
		
		$this->render('journal', array(
//			'journalEvent' => $journalEvent,
//			'journalArticle' => $journalArticle,
			'journal' => $journal,
			'listJournal' => $listJournal,
			'page' => $page,
			'ads' => $ads,
//			'pageEvent' => $pageEvent,
//			'pageArticle' => $pageArticle,
			
		)); 
	
		
		
	}
	
	public function actionJournalCategory($categoryID)
	{
		$this->activePage = 'journal';
		Yii::app()->session['activePage'] = $this->activePage;
		
		$journal = Journal::model()->searchLatestJournal(5);
		
		$criteriaJournal = Journal::model()->searchJournalByCategory($categoryID);
		
		$total = Journal::model()->count($criteriaJournal);
		$page = new CPagination($total);
		$page->pageSize=6;
		$page->applyLimit($criteriaJournal);
		
		$listJournal = Journal::model()->findAll($criteriaJournal);
		
		$ads = ContentImage::model()->findAll('category = 2');
		
		$this->render('journal', array(

			'journal' => $journal,
			'listJournal' => $listJournal,
			'page' => $page,
			'ads' => $ads,

			
		)); 
	
		
		
	}
	
	public function actionJournalDetail()
	{
		$this->activePage = 'journal';
		Yii::app()->session['activePage'] = $this->activePage;
		
		$journalTitle = $_GET['journalTitle'];
		
		$journal = Journal::model()->findByAttributes(array(
			'title' => $journalTitle,
		));
		$relatedJournal = Journal::model()->searchLatestRelatedJournal(3, $journal->journal_category_id, $journal->id);
		
		$latestJournal = Journal::model()->searchLatestJournal(5);
		$ads = ContentImage::model()->findAll('category = 2');
		
		$this->render('journal_detail', array(
			'journal' => $journal,
			'relatedJournal' => $relatedJournal,
			'latestJournal' => $latestJournal,
			'ads' => $ads,
		));
	}
	
	
	public function actionPromotion()
	{
		$this->activePage = 'promotion';
		Yii::app()->session['activePage'] = $this->activePage;
		$promotions= Promotion::model()->findAll();
		$this->render('promotion', array('promotions' => $promotions));
	}
	
	public function actionPromotionDetail($id)
	{
		$this->activePage = 'promotion';
		Yii::app()->session['activePage'] = $this->activePage;
		
		$promotion= Promotion::model()->findByPk($id);
		$this->render('promotion_detail', array('promotion' => $promotion));
	}
	
	
	public function actionContact()
	{
		$this->activePage = 'contact';
		Yii::app()->session['activePage'] = $this->activePage;
		
		$model=new ContactForm;
		if(isset($_POST['ContactForm']))
		{
			$model->attributes=$_POST['ContactForm'];
			if($model->validate())
			{
				$name='=?UTF-8?B?'.base64_encode($model->name).'?=';
				$subject='=?UTF-8?B?'.base64_encode($model->subject).'?=';
				$headers="From: $name <{$model->email}>\r\n".
					"Reply-To: {$model->email}\r\n".
					"MIME-Version: 1.0\r\n".
					"Content-Type: text/plain; charset=UTF-8";

				//mail(Yii::app()->params['adminEmail'],$subject,$model->body,$headers);
				Yii::app()->user->setFlash('contact','Thank you for contacting us. We will respond to you as soon as possible.');
				$this->refresh();
			}
		}
		
		$this->render('contact',array('model'=>$model));
	}
	
	public function actionProfile($id)
	{
		$this->activePage = '';
		Yii::app()->session['activePage'] = $this->activePage;
		
		$user = User::model()->findByPk($id);
	
		$this->render('profile', array(
			'user' => $user,
		));
	}
	
	public function actionRegister()
	{
		$model = new User;
		$information = new Information;

		if (isset($_POST['User'], $_POST['Information']))
		{
			$model->attributes = $_POST['User'];
			$information->attributes = $_POST['Information'];
			$information->timedate = date(DATE_ATOM);

			$dbTransaction = Yii::app()->db->beginTransaction();
			try
			{
				$valid = true;
				$user = User::model()->findByAttributes(array('email'=>$model->email));
				if($user!=null)
				{
					$valid=false;
					$model->addError('error', 'Email sudah terdaftar');
				}
				if ($valid)
					$valid = $information->save();
				if ($valid)
				{
					$model->information_id = $information->id;
					$model->user_category_id = 3;
					$model->is_inactive = 1;
					$model->activation_code = sha1(uniqid('activation', true) . $model->email);
					$valid = $model->save() && $valid;
				}

				if ($valid)
				{
					$dbTransaction->commit();
		
					$headers = "Content-type: text/html;charset=iso-8859-1\r\nFrom: ".Yii::app()->params['adminEmail']."\r\nReply-To: ".Yii::app()->params['adminEmail'];
					$message = CHtml::openTag('html') . CHtml::openTag('body') .
							'Please click the following link to activate your Course Net Profile:' . CHtml::tag('br') .
							CHtml::link('Activate Profile', 'http://'.$_SERVER['SERVER_NAME'].CController::createUrl('activate', array('id'=>$model->id, 'activation'=>$model->activation_code)), array('target'=>'_blank')) .
							CHtml::closeTag('body') . CHtml::closeTag('html');
//					mail($model->email, 'Inquiry From Course Net', $message, $headers);
					
					$this->redirect(array('emailConfirmation'));
				}
				else
					$dbTransaction->rollback();
			}
			catch (Exception $e)
			{
				$dbTransaction->rollback();
			}
		}

		$this->render('register', array(
			'model' => $model,
			'information' => $information,
		));
	}
	
	public function actionActivate($id, $activation)
	{
		$model = User::model()->resetScope()->findByPk($id);

		if ($model->activation_code === $activation && (int) $model->is_inactive === ActiveRecord::INACTIVE)
		{
			$model->is_inactive = ActiveRecord::ACTIVE;
			if ($model->validate(array('is_inactive')) && $model->update(array('is_inactive')))
				$this->redirect(array('user/profile', 'id' => $model->id));
//				Yii::app()->user->setFlash('activate', 'Your account profile has been activated.');
		}

		$this->render('activate');
	}
	
	public function actionAjaxHtmlLogin()
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$userCategoryId = isset(Yii::app()->session['UserCategoryId']) ? Yii::app()->session['UserCategoryId'] : 3;
			
			$model = new LoginForm();

			if (isset($_POST['LoginForm']))
			{
				$model->attributes = $_POST['LoginForm'];
				$model->user_category_id = $userCategoryId;
				
				if ($model->validate() && $model->login())
				{
					
					echo CHtml::script('window.location.href = "' . Yii::app()->user->getReturnUrl(array('user/profile', 'id' => Yii::app()->user->id)) . '";');
				}
					
			}
			
			$this->renderPartial('_login', array(
				'model' => $model,
				'userCategoryId' => $userCategoryId,
			));
		}
	}
	
	public function actionAjaxHtmlAccount($userCategoryId)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			Yii::app()->session['UserCategoryId'] = $userCategoryId;
			
			$this->renderPartial('_login', array(
				'model' => new LoginForm(),
				'userCategoryId' => $userCategoryId,
			));
		}
	}
	
	public function actionLogout()
	{
		Yii::app()->user->logout();
		
		$this->redirect(Yii::app()->homeUrl);
	}
	
	public function actionForgetPassword()
	{
		$this->activePage = '';
		Yii::app()->session['activePage'] = $this->activePage;
		
		$this->render('forget_password');
	}
	
	public function actionSubscribe()
	{
		$model = new Subscribe;

		$valid = false;
		
		if (isset($_POST['SubscribeName'], $_POST['SubscribeEmail']))
		{
			$model->name = $_POST['SubscribeName'];
			$model->email = $_POST['SubscribeEmail'];
			$valid = $model->save();
		}
		
		$this->render('subscribe', array(
			'valid'=>$valid,
		));
	}
	
	public function actionEmailConfirmation()
	{
		$this->render('email_confirmation');
	}
	
	
	
}
