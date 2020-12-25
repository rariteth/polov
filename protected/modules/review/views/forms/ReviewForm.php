<?php
return [
  'class' => 'form one-column-form responses-section__form',

  'elementsLayout' => '<div class="form-row"><div class="form-field">{input}{error}{hint}</div></div>',

  'elements' => [
    'rating' => [
      'layout' => '<div class="form-row form-row--rating">
          <div class="form-label">
            <label>Ваша оценка</label>
          </div>
          <div class="form-field">
            <div class="rating-stars js-rating-stars">
              <div class="star"></div>
              <div class="star"></div>
              <div class="star"></div>
              <div class="star"></div>
              <div class="star"></div>
            </div>
            {input}
          </div>
        </div>',
      'type' => 'text',
      'style' => 'display: none'
    ],
    'text_positive' => [
      'type' => 'textarea',
      'placeholder' => '+ Плюсы',
      'rows' => 4
    ],
    'text_negative' => [
      'type' => 'textarea',
      'placeholder' => '- Минусы',
      'rows' => 4
    ],
    'text' => [
      'type' => 'textarea',
      'placeholder' => 'Комментарий',
      'rows' => 6
    ],
    'author_name' => [
      'type' => 'text',
      'placeholder' => 'Имя',
    ],
    'author_email' => [
      'type' => 'text',
      'placeholder' => 'Email',
    ],
    'model'=> ['type' => 'hidden'],
    'model_id'=> ['type' => 'hidden'],
    //'url' => ['type' => 'hidden']
  ],

  'buttons' => [
    'submit' => [
      'type' => 'htmlButton',
      'class' => 'submit-button',
      'label' => 'Отправить'
    ]
  ],
];