<?php
  /**
  * @var BOrderPaymentTypeController $this
  * @var BOrderPaymentType $model
  */
  Yii::app()->breadcrumbs->show();

  $this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
      array('name' => 'id', 'class' => 'BPkColumn', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
      array('name' => 'position', 'htmlOptions' => array('class' => 'span1'), 'class' => 'OnFlyEditField', 'filter' => false),
      array('name' => 'name', 'htmlOptions' => array('class' => 'span6'), 'class' => 'OnFlyEditField'),
      array('name' => 'notice', 'filter' => false),
      array('name' => '1c_id', 'class' => 'OnFlyEditField', 'filter' => false, 'htmlOptions' => array('class' => 'span2')),
      array('name' => '1c_name', 'class' => 'OnFlyEditField', 'filter' => false, 'htmlOptions' => array('class' => 'span3')),
      array('name' => 'visible', 'class' => 'JToggleColumn', 'filter' => CHtml::listData($model->yesNoList(), 'id', 'name')),
      array(
        'class' => 'BButtonColumn',
        'template' => '{update}'
      ),
    ),
  ));