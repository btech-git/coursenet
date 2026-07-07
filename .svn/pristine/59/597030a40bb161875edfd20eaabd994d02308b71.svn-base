<?php

class PaymentController extends Controller
{
	public $layout = '/adminLayout/column2';
	
	public function loadModel($id){
		$model = PaymentHeader::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}
	
	public function loadState(&$model){
		if (isset($_POST['PaymentHeader']))
			$model->header->attributes = $_POST['PaymentHeader'];
		
		if (isset($_POST['PaymentDetail']))
		{
			foreach ($_POST['PaymentDetail'] as $i => $detail)
			{
				if (isset($model->details[$i]))
					$model->details[$i]->attributes = $detail;
				else
				{
					$paymentDetail = new PaymentDetail();
					$paymentDetail->attributes = $detail;
					$model->details[] = $paymentDetail;
				}
			}
			if (count($_POST['PaymentDetail']) < count($model->details))
				array_splice($model->details, $i + 1);
		}
		else
			$model->details = array();
	}
	
	public function instantiate($id){
		if ($id == null)
			$model = new PaymentComponent(new PaymentHeader(), array());		
		else
		{
			$paymentHeader = $this->loadModel($id);
			$model = new PaymentComponent($paymentHeader, $paymentHeader->paymentDetails);
		}
		
		return $model;
	}
	
	public function actionCreate(){
		$model = $this->instantiate(null);
		
		$model->generateCodeNumber(date('m'), date('y'));
		
		$allocationRequestDetail = Search::bind(new AllocationRequestDetail('search'), (isset($_GET['AllocationRequest']) ? $_GET['AllocationRequest'] : ''));
		$allocationRequestDetailDataProvider = $allocationRequestDetail->searchIsInstallmentIsOneAndNotFullyPaid();
//		$allocationRequestDetailDataProvider = $allocationRequestDetail->search();
		if (isset($_POST['Submit']))
		{
			$this->loadState($model);
			if ($model->save(Yii::app()->db))
				$this->redirect(array('view', 'id' => $model->header->id));
		}
		
		$this->render('create', array(
			'model' => $model,
			'allocationRequestDetail' => $allocationRequestDetail,
			'allocationRequestDetailDataProvider' => $allocationRequestDetailDataProvider
		));
	}
	
	public function actionView($id)	{
		$model = $this->loadModel($id);
		
		$criteria = new CDbCriteria;
		$criteria->compare('payment_header_id', $model->id);
		$detailsDataProvider = new CActiveDataProvider('PaymentDetail', array(
			'criteria' => $criteria,
		));
		
		$this->render('view', array(
			'model' => $model,
			'detailsDataProvider' => $detailsDataProvider,
		));
	}
	
	public function actionUpdate($id){
		$model = $this->instantiate($id);
		
		$allocationRequestDetail = Search::bind(new AllocationRequestDetail('search'), (isset($_GET['AllocationRequest']) ? $_GET['AllocationRequest'] : ''));
		$allocationRequestDetailDataProvider = $allocationRequestDetail->searchIsInstallmentIsOneAndNotFullyPaid();
		
		if (isset($_POST['Submit']))
		{
			$this->loadState($model);
			if ($model->save(Yii::app()->db))
				$this->redirect(array('view', 'id' => $model->header->id));
		}
		
		$this->render('update', array(
			'model' => $model,
			'allocationRequestDetail' => $allocationRequestDetail,
			'allocationRequestDetailDataProvider' => $allocationRequestDetailDataProvider
		));
	}
	
	public function actionAdmin(){
		$model = Search::bind(new PaymentHeader('search'), isset($_GET['PaymentHeader']) ? $_GET['PaymentHeader'] : array( ));

		$dataProvider = $model->search();

		$this->render('admin', array(
			'model' => $model,
			'dataProvider' => $dataProvider,
		));
	}
	
	public function actionDelete($id)
	{
		if (Yii::app()->request->isPostRequest)
		{
			$model = $this->loadModel($id);
			
			foreach ($model->paymentDetails as $detail)
			{
				$detail->delete();
			}
			
			$model->delete();
			
			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}
	
	public function actionAjaxJsonAllocationRequest($id)
	{
		if (Yii::app()->request->isAjaxRequest){
			$model = $this->instantiate($id);
			$this->loadState($model);

			$allocationRequest = AllocationRequest::model()->findByPk($model->header->allocationRequestDetail->allocation_request_id);

			$object = array(
				'userFullName' => CHtml::encode(CHtml::value($model->header, 'allocationRequestDetail.user.information.full_name')),
				'userEmail' => CHtml::encode(CHtml::value($model->header, 'allocationRequestDetail.user.email')),
				'unitPrice' => CHtml::encode(CHtml::value($model->header, 'allocationRequestDetail.unit_price')),
				'allocationRequestMaterialName' => CHtml::encode(CHtml::value($allocationRequest, 'material.name')),
				'allocationRequestShiftName' => CHtml::encode(CHtml::value($allocationRequest, 'shiftPackageIdMain.shift.name')),
				'allocationRequestShiftDescription' => CHtml::encode(CHtml::value($allocationRequest, 'shiftPackageIdMain.shift.description')),
				'allocationRequestAlternativeShiftName' => CHtml::encode(CHtml::value($allocationRequest, 'shiftPackageIdAlternative.shift.name')),
				'allocationRequestAlternativeShiftDescription' => CHtml::encode(CHtml::value($allocationRequest, 'shiftPackageIdAlternative.shift.description')),
			);

			echo CJSON::encode($object);
		}
	}
	
	public function actionAjaxHtmlAddDetail($id)
	{
		if (Yii::app()->request->isAjaxRequest){
			$model = $this->instantiate($id);
			$this->loadState($model);
			
			$model->details[] = new PaymentDetail();
			
			$this->renderPartial('_detail', array(
				'model' => $model
			));
		}
	}
	
	public function actionAjaxHtmlRemoveDetail($id, $index)
	{
		if (Yii::app()->request->isAjaxRequest){
			$model = $this->instantiate($id);
			$this->loadState($model);
			
			array_splice($model->details, $index, 1);
			
			$this->renderPartial('_detail', array(
				'model' => $model
			));
		}
	}
	
	public function actionAjaxJsonTotal($id)
	{
		if (Yii::app()->request->isAjaxRequest){
			$model = $this->instantiate($id);
			$this->loadState($model);
			
			$object = array(
				'grandTotal' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
					CHtml::value($model, 'grandTotal')))
			);
			
			echo CJSON::encode($object);
		}
	}
}