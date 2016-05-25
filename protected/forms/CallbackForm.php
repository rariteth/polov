<?php
return array(
  'class' => 'form two-columns-form callback-form',

  'elements' => array(
    'phone' => array('type' => 'tel', 'class' => 'inp js-autofocus-inp'),
    'name' => array('type' => 'text'),
  ),

  'buttons' => array(
    'submit' => array(
      'type' => 'button',
      'class' => 'btn green-btn h33btn p12btn s18 uppercase medium',
      'value' => 'Отправить заявку'
    )
  ),
);