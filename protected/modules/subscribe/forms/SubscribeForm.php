<?php
return array(
  'class' => 'subscribe-form',

  'elementsLayout' => '{input}{error}{hint}',

  'layout' => "{elements}{buttons}",

  'elements' => array(

    'email' => array(
      'class' => 'inp',
      'type' => 'text',
      'placeholder' => 'Email',
    ),

  ),

  'buttons' => array(
    'submit' => array(
      'type' => 'htmlSubmit',
      'class' => 'btn',
      'label' => '<i class="icon"></i>'
    ),
  ),
);
