<?php
  /**
  * @var BProductVolumeController $this
  * @var BProductVolume $model
  */
  Yii::app()->breadcrumbs->show();

  $this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
      array('name' => 'id', 'class' => 'BPkColumn', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
      array('name' => 'position', 'htmlOptions' => array('class' => 'span1'), 'class' => 'OnFlyEditField', 'filter' => false),
      array('name' => 'name', 'htmlOptions' => array('class' => 'span6'), 'class' => 'OnFlyEditField'),
      ['name' => 'facetAlias', 'class' => 'OnFlyEditField', 'header' => 'Алиас фильтра', 'htmlOptions' => ['class' => 'span2'], 'filter' => false],
      ['name' => 'facetPosition', 'class' => 'OnFlyEditField', 'header' => 'Позиция фильтра', 'htmlOptions' => ['class' => 'span2'], 'filter' => false],
      array('class' => 'BButtonColumn'),
    ),
  ));