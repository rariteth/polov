<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\similar;
use Yii;
use RowGridWidget;
use argilla\elasticSearch\similar\models\BSimilarItem;

class SimilarItemWidget extends RowGridWidget
{
  public $header = 'Критерия похожести';

  protected function getColumns()
  {
    return [
      [
        'name' => 'name',
        'class' => 'OnFlyEditField',
        'ajaxUrl' => Yii::app()->controller->createUrl($this->urlRoute.'/onflyedit'),
        'header' => 'Название',
        'htmlOptions' => ['class' => 'span1'],
      ],
      [
        'name' => 'boost',
        'class' => 'OnFlyEditField',
        'ajaxUrl' => Yii::app()->controller->createUrl($this->urlRoute.'/onflyedit'),
        'header' => 'Boost',
        'htmlOptions' => ['class' => 'span1'],
      ],
      [
        'name' => 'parameter',
        'class' => 'OnFlyEditField',
        'ajaxUrl' => Yii::app()->controller->createUrl($this->urlRoute.'/onflyedit'),
        'header' => 'Параметр',
        'htmlOptions' => ['class' => 'span1'],
      ],
      [
        'name' => 'field_type',
        'class' => 'OnFlyEditField',
        'ajaxUrl' => Yii::app()->controller->createUrl($this->urlRoute.'/onflyedit'),
        'header' => 'Тип поля',
        'dropDown' => BSimilarItem::$FIELD_TYPES,
        'htmlOptions' => ['class' => 'span1'],
      ],
      [
        'name' => 'data_type',
        'class' => 'OnFlyEditField',
        'ajaxUrl' => Yii::app()->controller->createUrl($this->urlRoute.'/onflyedit'),
        'header' => 'Тип данных',
        'dropDown' => BSimilarItem::$DATA_TYPES,
        'htmlOptions' => ['class' => 'span1'],
      ],
      [
        'name' => 'condition_type',
        'class' => 'OnFlyEditField',
        'ajaxUrl' => Yii::app()->controller->createUrl($this->urlRoute.'/onflyedit'),
        'header' => 'Тип условия',
        'dropDown' => BSimilarItem::$CONDITION_TYPES,
        'htmlOptions' => ['class' => 'span1'],
      ],
      [
        'class' => 'JToggleColumn',
        'name' => 'visible',
        'action' => $this->urlRoute.'/toggle'
      ],
    ];
  }
}


