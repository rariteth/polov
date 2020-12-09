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
      'layout' => '<div class="form-row">
      <div class="form-label form-label--big">
        <label>Оставьте комментарий</label>
      </div>
      <div class="form-field">
        {input}{error}
      </div>
    </div>',
      'type' => 'textarea',
      'rows' => 3
    ),
  ),

  'buttons' => array(
    'submit' => array(
      'type'  => 'submit',
      'class' => 'submit-button',
      'value' => 'Отправить форму'
    ),
  ),
);
