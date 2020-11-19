<?php
  /**
  * @var \argilla\modules\project\controllers\BProjectController $this
  * @var \argilla\modules\project\models\BProject $model
  */
  Yii::app()->breadcrumbs->show();

  $this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
      array('name' => 'id', 'class' => 'BPkColumn', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
      array('name' => 'name'),
      array('name' => 'date', 'filter' => false),
      array(
        'name' => 'BProductSection',
        'header' => 'Разделы',
        'class' => 'BPopupColumn',
        'iframeAction' => '/product/productSection/index',
      ),
      array(
        'name' => 'BProduct',
        'header' => 'Товары',
        'class' => 'BPopupColumn',
        'iframeAction' => '/product/product/index',
      ),
      array('class' => 'JToggleColumn', 'name' => 'visible'),
      array('class' => 'BButtonColumn'),
    ),
  ));