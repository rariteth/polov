<?php
/**
 * @var FOrderForm $this
 */
return array(
  'type' => 'form',
  'layout' => "{elements}\n",
  'elements' => array(

    'payment_type_id' => array(
      'layout' => '<div class="form-row"><div class="form-field form-field--radio">{input}{error}</div></div>',
      'separator' => '',
      'type' => 'radiolist',
      'items' => CHtml::listData(OrderPaymentType::model()->findAll(), 'id', 'name'),
      'template' => '<div class="radio-input"><label class="radio js-radio">{input}{labelTitle}</label></div>'
    ),
    'system_payment_type_id' => array(
      'template' => '<div class="payment-input">{input}{label}</div> ',
      'class' => 'hidden',
      'separator' => '',
      'type' => 'radiolist',
      'items' => CHtml::listData(PlatronPaymentType::model()->findAll(), 'id', 'image'),
    ),

    'billDetails' => require Yii::getPathOfAlias(FOrderForm::$DEFAULT_FORMS_PATH.'BillDetailsForm').'.php',

    /*
   'payment_type_id' => array(
      'type' => 'RadioListWithChildrenWidget',
      'layout' => '<div class="form-row"><div class="form-field">{input} {hint}{error}</div></div>',
      'options' => [
        'template' => '<div class="radio-field">{input}{label}{childForm}</div>',
        'attributeValue' => 'id',
        'attributeLabel' => 'label',
        'separator' => '',
      ],
      'elementItems' => OrderPaymentType::model()->regionScope()->getTypesByBasketContent(),
      'form' => $this
    ),*/
  )
);
