<?php
  /**
  * @var BPromoCodeController $this
  * @var BPromoCode $model
  */
  Yii::app()->breadcrumbs->show();

  $this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
      array('name' => 'id', 'class' => 'BPkColumn', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
      array('name' => 'code'),
      array('name' => 'discount'),
      array('name' => 'notice', 'filter' => false),
      array('name' => 'disposable', 'value' => '$data->disposable ? "Да" : "Нет"', 'filter' => array('Нет', 'Да')),
      array('name' => 'period', 'filter' => false),
      array('name' => 'used', 'filter' => false, 'htmlOptions' => array('class' => 'span1')),
      array('name' => 'active', 'value' => '$data->active ? "Да" : "Нет"', 'filter' => array('Нет', 'Да')),
      array('name' => 'for_all_products', 'value' => '$data->for_all_products ? "Да" : "Нет"', 'filter' => array('Нет', 'Да')),
      array(
        'name' => 'BProduct',
        'header' => 'Товары',
        'class' => 'BPopupColumn',
        'iframeAction' => '/product/product/index',
      ),
      array('class' => 'BButtonColumn'),
    ),
  ));