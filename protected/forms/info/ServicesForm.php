<?php
return array(
  'class' => 'form one-column-form',
  'elements' => array(
    'categoryId' => [
      'class' => 'js-services-list js-change-form-category',
      'type' => 'dropdownlist',
      'items' => [
          "1" => 'Укладка напольных покрытий',
          "2" => 'Монтаж террасной доски, ступеней, ограждений из&nbsp;ДПК',
          "3" => 'Просчет материалов для обустройства террасы',
          "4" => 'Выезд менеджера с&nbsp;образцами',
          "5" => 'Услуги дизайнера',
          "6" => 'Доставка напольных покрытий',        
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
    /*    'question' => array(
          'layout' => '<div class="form-row">
          <div class="form-label form-label--big">
            <label>Оставьте комментарий</label>
          </div>
          <div class="form-field" => '
            {input}{error}
          </div>
        </div>',
          'type' => 'textarea',
          'rows' => 3
        ),*/
  ),

  'buttons' => array(
    'submit' => array(
      'type'  => 'submit',
      'class' => 'submit-button',
      'value' => 'Оформить заказ'
    ),
  ),
);
