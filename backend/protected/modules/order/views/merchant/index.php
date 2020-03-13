<?php
  /**
  * @var BMerchantController $this
  * @var BMerchant $model
  */
  Yii::app()->breadcrumbs->show();

  $this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
      array('name' => 'id', 'class' => 'BPkColumn', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
      array('name' => 'name', 'htmlOptions' => array('class' => 'span6'), 'class' => 'OnFlyEditField'),
      array('name' => 'description'),
      array('name' => 'code'),
      array('name' => 'shop_id'),
      array('name' => 'decryptedApiKey'),
      array('class' => 'BButtonColumn'),
    ),
  ));