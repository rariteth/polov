<?php
return array(
  'type' => 'form',

  'layout' => "{elements}\n",

  'elements' => array(

    'delivery_type_id' => array(
      'type' => 'radiolist',
      'separator' => '',
      'layout' => '<div class="form-row"><div class="form-field">{input} {hint}{error}</div></div>',
      'template' => '<div class="radio-field">{input}{label}</div>',
      'items' => CHtml::listData(OrderDeliveryType::model()->regionScope()->findAll(), 'id', 'label'),
    ),

    'delivery_type_item_id' => array(
      'type' => 'FormInputWidget',
      'visible' => true,
      'layout' => '<div class="form-row"><div class="form-field">{input} {hint}{error}</div></div>',

      'coreType' => 'radiolist',
      'options' => [
        'template' => '<div class="radio-field">{input}{label}{childrenForm}</div>',
        'attributeValue' => 'id',
        'attributeLabel' => 'label'
      ],
      'elementItems' => OrderDeliveryType::model()->regionScope()->findAll(),
    ),

    'address' => array(
      'type' => 'text',
      'required' => true
    ),

    'distance' => array(
      'type' => 'text',
      'class' => 'inp delivery-distance-inp',
      'layout' => '<div class="form-label">{label}</div><div class="form-field">{input} + 20 руб за км: введите расстояние (км){error}</div>',
    ),

/*    'rememberAddress' => array(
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