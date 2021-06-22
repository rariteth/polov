<?php
return [
  'class' => 'form one-column-form',
  
  'id' => 'reviews-form',

  'elementsLayout' => '<div class="form-row"><div class="form-label">{label}</div><div class="form-field">{input}{error}{hint}</div></div>',

  'elements' => [
/*    'rating' => [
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
    ],*/

    'author_name' => [
      'type' => 'text',
      'label' => 'Имя'
      //'placeholder' => 'Имя',
    ],

    'text_positive' => [
      'type' => 'textarea',
      'label' => 'Плюсы'
      //'placeholder' => '+ Плюсы',
      //'rows' => 4
    ],
    'text_negative' => [
      'type' => 'textarea',
      'label' => 'Минусы'
      //'placeholder' => '- Минусы',
      //'rows' => 4
    ],
    'text' => [
      'type' => 'textarea',
      'label' => 'Ваш комментарий',
      //'placeholder' => 'Комментарий',
      'rows' => 4
    ],

/*    'author_email' => [
      'type' => 'text',
      'placeholder' => 'Email',
    ],*/
    'model'=> ['type' => 'hidden'],
    'model_id'=> ['type' => 'hidden'],
    //'url' => ['type' => 'hidden']
  ],

  'buttons' => [
    'submit' => [
      'type' => 'htmlButton',
      'class' => 'submit-button',
      'label' => 'Отправить отзыв'
    ]
  ],
];