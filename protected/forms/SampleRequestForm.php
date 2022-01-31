<?php
return array(
  'class' => '',
  'elements' => array(
    'name' => array(
      'type' => 'text',
      'placeholder' => 'Ваше имя',
      'layout' => '<div class="form-row">
                    <div class="form-label">
                    {label}
                    </div>
                    <div class="form-field">
                      {input}{error}
                    </div>
                  </div>'
    ),
    '<div class="popup__subtitle">Куда отправить вам фото?<br>Введите E-mail или выберите один из мессенджеров</div>',
    'email' => array(
      'type' => 'text',
      'placeholder' => 'Ваш E-mail',
      'layout' => '<div class="form-row">
                    <div class="form-label">
                    {label}
                    </div>
                    <div class="form-field">
                      {input}{error}
                    </div>
                  </div>'
    ),
    'phone_whatsapp' => array(
      'type' => 'tel',
      'placeholder' => 'Ваш WhatsApp',
      'layout' => '<div class="form-row">
                    <img src="/i/photos-popup-whatsapp.png" alt="" class="form-pic">
                    <div class="form-label">
                      {label}
                    </div>
                    <div class="form-field">
                      {input}{error}
                    </div>
                  </div>'
    ),
    'phone_telegram' => array(
      'type' => 'tel',
      'placeholder' => 'Ваш Telegram',
      'layout' => '<div class="form-row">
                    <img src="/i/photos-popup-telegram.png" alt="" class="form-pic">
                    <div class="form-label">
                      {label}
                    </div>
                    <div class="form-field">
                      {input}{error}
                    </div>
                  </div>'
    ),
    'product_id' => array(
      'type' => 'hidden',
    ),
  ),
  'buttons' => array(
    'submit' => array(
      'type' => 'submit',
      'class' => 'submit-button btn orange-btn',
      'value' => 'Отправить'
    ),
  ),
);
