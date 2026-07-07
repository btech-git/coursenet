<?php

/**
 * @property integer $id
 * @property string $amount
 * @property string $memo
 * @property integer $payment_category_id
 * @property integer $payment_header_id
 * @property integer $is_inactive
 *
 * @property PaymentCategory $paymentCategory
 * @property PaymentHeader $paymentHeader
 */
class PaymentDetailBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblcn_payment_detail';
	}

	public function rules()
	{
		return array(
			array('amount, payment_category_id, payment_header_id', 'required'),
			array('payment_category_id, payment_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('amount', 'length', 'max'=>18),
			array('memo', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, amount, memo, payment_category_id, payment_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'paymentCategory' => array(self::BELONGS_TO, 'PaymentCategory', 'payment_category_id'),
			'paymentHeader' => array(self::BELONGS_TO, 'PaymentHeader', 'payment_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'amount' => 'Amount',
			'memo' => 'Memo',
			'payment_category_id' => 'Payment Category',
			'payment_header_id' => 'Payment Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.amount', $this->amount, true);
		$criteria->compare('t.memo', $this->memo, true);
		$criteria->compare('t.payment_category_id', $this->payment_category_id);
		$criteria->compare('t.payment_header_id', $this->payment_header_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
