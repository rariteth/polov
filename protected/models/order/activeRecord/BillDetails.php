<?php
class BillDetails extends CFormModel
{
  public $name;

  public $inn;

  public $kpp;

  public $legalAddress;

  public $address;

  public $bank;

  public $bik;

  public $account;

  public $corAccount;
  
  public $withNds;

  public function rules()
  {
    return [
      ['name,inn,kpp,legalAddress,address,bank,bik,account,corAccount', 'requiredInDepended'],
      //['name,inn,kpp,legalAddress,address,bank,bik,account,corAccount', 'safe'],
      ['withNds', 'safe']
    ];
  }

  public function requiredInDepended($attribute)
  {
    $paymentTypeId = Yii::app()->request->getParam(OrderPayment::class, ['payment_type_id' => null])['payment_type_id'];
      if( $paymentTypeId != OrderPaymentType::NON_CASH)
        return;

      if( empty($this->{$attribute}) )
        $this->addError($attribute, 'Необходимо заполнить поле «'.$this->getAttributeLabel($attribute).'».');
  }

  public function attributeLabels()
  {
    return [
      'name' => 'Название',
      'inn' => 'ИНН',
      'kpp' => 'КПП',
      'legalAddress' => 'Юридический адрес',
      'address' => 'Фактический адрес',
      'bank' => 'Банк - наименование',
      'bik' => 'БИК',
      'account' => 'Расчётный счёт',
      'corAccount' => 'Корреспондентский счёт',
      'withNds' => 'с НДС',
    ];
  }


}