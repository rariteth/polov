<?php
$template = '<div class="form-row"><div class="form-label">{label}</div><div class="form-field">{input}{error}</div></div>';
$templateComment = '<div class="form-row"><div class="form-field">{input}{error}</div></div>';

return array(
  'class' => 'form two-columns-form basket-form',
  'elements' => array(

    'name' => array(
      'type' => 'text',
      'layout' => $template
    ),

    'phone' => array(
      'type' => 'tel',
      'layout' => $template
    ),

    'email' => array(
      'type' => 'text',
      'layout' => $template
    ),

    FOrderForm::PAYMENT_FORM => require Yii::getPathOfAlias(FOrderForm::$DEFAULT_FORMS_PATH.'OrderPaymentForm').'.php',

    FOrderForm::DELIVERY_FORM => require Yii::getPathOfAlias(FOrderForm::$DEFAULT_FORMS_PATH.'OrderDeliveryForm').'.php',

    'agreementConfirmed' => array(
      'type' => 'checkbox',
      'required' => false,
      'layout' => '<div class="checkbox-field">{input}{label}</div>{error}',
      'label' => 'Я ознакомлен и согласен с <a href="#agreement" class="js-overlay">пользовательским соглашением</a>'
    ),

    'comment' => array(
      'type' => 'textarea',
      'class' => 'textarea',
      'layout' => $templateComment
    ),
  ),

  'buttons' => array('submit' => array(
    'type' => 'htmlButton',
    'label' => 'Оформить заказ',
    'class' => 'js-order-submit-button center btn green-btn h33btn p12btn uppercase s19 medium',
  ))
);