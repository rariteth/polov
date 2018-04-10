<?php
  /**
  * @var BTagController $this
  * @var BTag $model
  */
  Yii::app()->breadcrumbs->show();

  $this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
      array('name' => 'id', 'class' => 'BPkColumn', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
      array('name' => 'name', 'htmlOptions' => array('class' => 'span3'), 'class' => 'OnFlyEditField'),
      array('name' => 'header', 'htmlOptions' => array('class' => 'span6'), 'class' => 'OnFlyEditField'),
      array('name' => 'group', 'filter' => TagModule::$tagGroupList),
      array('class' => 'JToggleColumn', 'name' => 'catalog_visible'),
      array('class' => 'JToggleColumn', 'name' => 'selection_visible'),
      array('class' => 'JToggleColumn', 'name' => 'small_filter'),
      array('class' => 'JToggleColumn', 'name' => 'visible'),
      array('class' => 'BButtonColumn'),
    ),
  ));