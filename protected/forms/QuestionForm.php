<?php
return array(
  'class' => 'form one-column-form',
  'elements' => array(
    'name' => array(
      'type' => 'text',
    ),
    'phone' => array(
      'type' => 'tel',
    ),
    'email' => array(
      'type' => 'text',
    ),
    'question' => array(
      'type' => 'textarea',
    ),
    'verifyCode' => array(
      'type' => 'GCaptcha',
      'layout' => '<div class="form-row" style="text-align: center; order: 1; "><div class="form-field">{input}{error}</div></div>',
    ),
  ),

  'buttons' => array(
    'submit' => array(
      'type'  => 'submit',
      'class' => 'submit-button',
      'value' => 'Отправить'
    ),
  ),
);
