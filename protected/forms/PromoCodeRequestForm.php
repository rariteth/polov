<?php
return array(
  'class' => 'form one-column-form promocode-form',

  'elementsLayout' => '<div class="form-row"><div class="form-field">{input}{error}<div class="form-field-hint">{hint}</div></div></div>',

  'elements' => array(
    'name' => array(
      'type' => 'text',
      'placeholder' => 'Ваше имя *',
      'class' => 'inp',
    ),
    'phone' => array(
      'type' => 'tel',
      'placeholder' => 'Телефон *',
      'class' => 'inp',
    ),
    'email' => array(
      'type' => 'email',
      'placeholder' => 'Электронная почта *',
      'class' => 'inp',
    ),
    'content' => array(
      'type' => 'textarea',
      'placeholder' => 'Введите интересующие вас артикулы и каталоги. Возможно, у вас какой-то другой вопрос?',
      'class' => 'textarea',
      'rows' => 5,
    ),
    /*
    '<div class="form-hint">
      <span class="required">*</span> Нажимая на кнопку "Заказать звонок", я подтверждаю, что ознакомлен и&nbsp;согласен с <a href="/privacy_policy/" target="_blank">Политикой конфиденциальности</a> и даю письменное согласие на&nbsp;обработку своих персональных данных.
    </div>',
    */
  ),

  'buttons' => array(
    'submit' => array(
      'type' => 'htmlButton',
      'class' => 'submit-button',
      'label' => 'Отправить запрос'
    )
  ),
);
