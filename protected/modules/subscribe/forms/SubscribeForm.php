<?php
return array(
  'class' => 'subscribe-form',

   'elementsLayout' => '<div class="form-row"><div class="form-field">{input}{error}<div class="form-field-hint">{hint}</div></div></div>',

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
