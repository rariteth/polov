<?php
return array(
  'class' => 'form two-columns-form small-form callback-form',
  'description' => '<!--noindex--><br><p style="font-size: 10px; margin-left: 50px; color: #6d6861; margin-bottom: 0;">Нажимая кнопку, Вы даете согласие на обработку персональных данных. Данные используются для обратной связи и НЕ передаются третьим лицам.</p><!--/noindex-->',

  'elements' => array(
    'phone' => array('type' => 'tel', 'class' => 'inp js-autofocus-inp'),
    'name' => array('type' => 'text'),
  ),

  'buttons' => array(
    'submit' => array(
      'type' => 'button',
      'class' => 'submit-btn',
      'value' => 'Перезвоните мне'
    )
  ),
);