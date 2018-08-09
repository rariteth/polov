<?php
$deliveryTypes = OrderDeliveryType::model()->findAll();
$deliveryTypesList = array();
foreach ($deliveryTypes as $type)
{
  $deliveryTypesList[$type->id] = empty($type->notice) ? $type->name : '<div class="m10">' . $type->name . '</div>' . $type->notice;
}

return array(
  'type' => 'form',

  'layout' => "{elements}\n",

  'elements' => array(

    'delivery_type_id' => array(
      'layout' => '<div class="form-row radio-form-row">{input}{error}</div>',
      'type' => 'radiolist',
      'separator' => '',
      'items' => $deliveryTypesList,
      'template' => '<div class="radio-input"><label class="radio js-radio">{input}{labelTitle}</label></div>',
    ),

    'address' => array(
      'type' => 'textarea',
      'required' => true,
      'placeholder' => 'Адрес доставки'
    ),

    /*    'distance' => array(
          'type' => 'text',
          'class' => 'inp delivery-distance-inp',
          'layout' => '<div class="form-label">{label}</div><div class="form-field">{input} + 20 руб за км: введите расстояние (км){error}</div>',
        ),*/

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