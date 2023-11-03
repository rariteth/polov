<?php
return array(
  'class' => 'form one-column-form',
  'elements' => array(
    'categoryId' => [
      'class' => 'js-services-list js-change-form-category',
      'type' => 'dropdownlist',
      'items' => CHtml::listData(Info::model()->findByAttributes(['template' => 'services'])->getChildren(), 'id', 'name'),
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
      'value' => 'Оформить заказ'
    ),
  ),
);
