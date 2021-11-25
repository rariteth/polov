<?php
$deliveryTypeList = OrderDeliveryType::model()->findAll();
//(new site\filters\OrderDeliveryTypeFilter)->filter($deliveryTypeList);

return array(
  'type' => 'form',

  'layout' => "{elements}\n",

  'elements' => array(

    'delivery_type_id' => array(
      'layout' => '<div class="form-row radio-form-row">{input}{error}</div>',
      'type' => 'radiolist',
      'items' => $deliveryTypeList,
      'attributes' => [
        'separator' => '',
        'template' => '<div class="radio-input"><label class="radio js-radio">{input}{labelTitle}</label>{hint}</div>',
        'hintTemplate' => '<i class="text-hint hint-anchor">
                <div class="text-hint__content hint-content">
                  <div class="text-container">
                  {hint}
                  </div>
                </div>
              </i>',
      ]
    ),

    'address' => array(
      'type' => 'text',
      'required' => true,
      'placeholder' => 'Адрес доставки'
    ),


    'pickpoint_id' => array(
      'layout' => '<div class="form-row"><div class="form-field">{input}{hint}{error}</div></div>',
      'type' => 'text',
      'required' => true,
      'style' => 'display: none'
    ),


        'distance' => array(
          'type' => 'text',
          'class' => 'inp delivery-distance-inp',
          'layout' => '<div class="form-label">{label}</div><div class="form-field">{input} + 45 руб за км: введите расстояние (км){error}</div>',
        ),

    /*  'rememberAddress' => array(
          'label' => Yii::t('template', 'Адрес доставки'),
          'type' => 'dropdownlist',
        ),

        'metro_id' => array(
          'type' => 'dropdownlist',
          'required' => true,
        ),

        'street' => array(
          'label' => Yii::t('template', 'Улица'),
          'type' => 'text',
          'required' => true,
        ),

        'house' => array(
          'label' => Yii::t('template', 'Дом'),
          'type' => 'text',
          'required' => true,
          'layout' => FormLayouts::ELEMENT_LEFT
        ),

        'case' => array(
          'label' => Yii::t('template', 'Корпус'),
          'type' => 'text',
          'layout' => FormLayouts::ELEMENT_RIGHT
        ),

        'building' => array(
          'label' => Yii::t('template', 'Строение'),
          'type' => 'text',
          'layout' => FormLayouts::ELEMENT_LEFT
        ),

        'porch' => array(
          'label' => Yii::t('template', 'Подъезд'),
          'type' => 'text',
          'layout' => FormLayouts::ELEMENT_RIGHT
        ),

        'room' => array(
          'label' => Yii::t('template', 'Квартира/офис'),
          'type' => 'text',
          'layout' => FormLayouts::ELEMENT_LEFT
        ),

        'doorphone' => array(
          'label' => Yii::t('template', 'Домофон'),
          'type' => 'text',
          'layout' => FormLayouts::ELEMENT_RIGHT
        ),*/
  ),
);
