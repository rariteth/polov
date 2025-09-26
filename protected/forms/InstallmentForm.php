<?php
return array(
  'class' => 'form one-column-form callback-form',

  'elementsLayout' => '<div class="form-row"><div class="form-field">{input}{error}<div class="form-field-hint">{hint}</div></div></div>',

  'elements' => array(
    'phone' => array(
      'type' => 'tel',
      'placeholder' => 'Номер телефона *',
    ),
    'name' => array(
      'type' => 'text',
      'placeholder' => 'Ваше имя',
    ),
    'content' => array(
      'type' => 'textarea',
      'placeholder' => 'Комментарий',
    ),
    '<div class="form-hint">
      <span class="required">*</span> Нажимая на кнопку "Получить предложение", я подтверждаю, что ознакомлен и&nbsp;согласен с <a href="/politika_konfidencialnosti/" target="_blank">Политикой конфиденциальности</a> и <a href="/publichnaya_oferta/" target="_blank">Публичной офертой</a> и даю письменное согласие на&nbsp;обработку своих персональных данных.
    </div>',
    'verifyCode' => array(
      'type' => 'GCaptcha',
      'layout' => '<div class="form-row" style="text-align: center; order: 1; "><div class="form-field">&nbsp;{input}{error}</div></div>',
    ),
  ),

  'buttons' => array(
    'submit' => array(
      'type' => 'htmlButton',
      'class' => 'submit-button',
      'label' => 'Получить предложение'
    )
  ),
);
