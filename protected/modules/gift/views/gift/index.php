<?php
  /**
  * @var \argilla\modules\gift\controllers\BGiftController $this
  * @var \argilla\modules\gift\models\BGiftGroup $model
  */
  Yii::app()->breadcrumbs->show();

  $this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
      array('name' => 'id', 'class' => 'BPkColumn', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
      array('name' => 'name'),
      array('name' => 'description', 'filter' => false),
      array(
        'name' => 'BProduct',
        'header' => 'Товары',
        'class' => 'BPopupColumn',
        'iframeAction' => '/product/product/index',
      ),
      array(
        'name' => \argilla\modules\gift\models\BGift::class,
        'header' => 'Подарки',
        'class' => 'BPopupColumn',
        'iframeAction' => '/product/product/index',
      ),
      array('class' => 'JToggleColumn', 'name' => 'visible'),
      array('class' => 'BButtonColumn'),
    ),
  ));