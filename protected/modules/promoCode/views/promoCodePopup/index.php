<?php
  /**
  * @var BPromoCodePopupController $this
  * @var BPromoCodePopup $model
  */
  Yii::app()->breadcrumbs->show();

  $this->widget('BGridView', array(
    'filter' => $model,
    'dataProvider' => $model->search(),
    'columns' => array(
        array('name' => 'id', 'class' => 'BPkColumn', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
        array('name' => 'promocode'),
        array('name' => 'notice', 'filter' => false),
        array('name' => 'active', 'value' => '$data->active ? "Да" : "Нет"', 'filter' => array('Нет', 'Да')),
        array('class' => 'BButtonColumn'),
      ),
    )
  );