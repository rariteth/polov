<?php
return array(
  'class' => 'form two-columns-form',
  'elements' => array(
    'email' => array(
      'type' => 'text',
    ),
    'name' => array(
      'type' => 'text',
    ),
    'offer_id' => array(
      'type' => 'hidden'
    ),
    'product_id' => array(
      'type' => 'hidden'
    )
  ),

  'buttons' => array(
    'submit' => array(
      'type'  => 'button',
      'class' => 'btn green-btn h33btn p12btn s18 uppercase medium',
      'value' => 'Отправить'
    ),
  ),
);
