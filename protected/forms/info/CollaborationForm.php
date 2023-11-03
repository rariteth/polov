<?php
return array(
  'class' => 'form one-column-form',
  'elements' => array(
    'categoryId' => [
      'class' => 'js-change-form-category',
      'type' => 'dropdownlist',
      'items' => [
          1 => 'Сотрудничество с новыми поставщиками',
          2 => 'Сотрудничество с&nbsp;дизайнерами, прорабами, архитекторами',
          3 => 'Участие в&nbsp;ТВ-проектах, размещение статей на&nbsp;информационных ресурсах'
      ],
      'encode' => false,
      'visible' => true,
      'layout' => '<div class="form-row form-row--huge-margin">
      <div class="form-label form-label--big">
        <label>Выберите категорию</label>
      </div>
      <div class="form-field">
        {input}{error}
      </div>
    </div>'
    ],
    'category' => ['type' => 'hidden', 'class' => 'js-form-category', 'visible' => true],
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
    'verifyCode' => array(
      'type' => 'GCaptcha',
      'layout' => '<div class="form-row" style="text-align: center; order: 1; "><div class="form-field">{input}{error}</div></div>',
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
