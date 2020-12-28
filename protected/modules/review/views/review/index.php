<?php
  /**
  * @var \argilla\modules\review\controllers\BReviewController $this
  * @var \argilla\modules\review\models\BReview $model
  */
  Yii::app()->breadcrumbs->show();

  $module = Yii::app()->getModule('review');
  $fields = $module->getConfig()->getProperty('fields', []);

  $this->widget(BGridView::class, array(
  'filterColumns' => $fields,
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
      array('name' => 'id', 'class' => 'BPkColumn', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
      array('name' => 'author_name'),
      array('name' => 'date',
        'class' => BDatePickerColumn::class,
        'value' => function($data) {return  $data->fDate.' '.$data->fTime;}
        ),
    array(
      'class' => CLinkColumn::class,
      'labelExpression' =>  function($item) {
          return $item->url ? 'Страница с отзывом' : '';
        },
      'urlExpression' => function($item){
          return $item->url;
      }),
    array('class' => JToggleColumn::class, 'name' => 'visible'),
      array('class' => 'BButtonColumn'),
    ),
  ));