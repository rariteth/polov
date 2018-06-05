<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class DeliveryTypeItemsWidget
 */
class DeliveryTypeItemsWidget extends CWidget
{
  /**
   * @var BOrderDeliveryType $model
   */
  public $model;

  public $header = 'Правила доставки';

  private $items;

  public function init()
  {
    if( is_null($this->model) )
      throw new CHttpException(500, 'Укажите свойство model для виджета '.__CLASS__);

    if( $this->isAvailable() )
      $this->items = BOrderDeliveryTypeItem::model()->findAllByAttributes(['order_delivery_type_id' => $this->model->id]);
  }

  public function run()
  {
    if( !$this->isAvailable() )
      return;

    echo '<tr><th><label>'.$this->header.'</label></th><td>';
    $this->renderGrid();
    echo '</td></tr>';
  }

  private function renderGrid()
  {
    $updateButtonClass = 'edit_button';

    $columns = array(
      array(
        'name' => 'priority',
        'class' => 'OnFlyEditField',
        'ajaxUrl' => Yii::app()->controller->createUrl('//order/orderDeliveryTypeItem/onflyedit'),
        'header' => 'Приоритет',
        'htmlOptions' => array('class' => 'span1'),
      ),
      array('name' => 'name', 'header' => 'Название'),
      array(
        'name' => 'assignment_id',
        'header' => 'Основной раздел',
        'class' => 'OnFlyEditField',
        'dropDown' => CMap::mergeArray(['' => 'Не задано'], BProductPartition::listData()),
        'ajaxUrl' => Yii::app()->controller->createUrl('/order/orderDeliveryTypeItem/onflyedit'),
        'htmlOptions' => array('class' => 'span3'),
      ),
      array(
        'name' => 'delivery_price',
        'header' => 'Цена доставки',
        'class' => 'OnFlyEditField',
        'ajaxUrl' => Yii::app()->controller->createUrl('/order/orderDeliveryTypeItem/onflyedit'),
        'htmlOptions' => array('class' => 'span3'),
      ),
      array(
        'name' => 'free_limit',
        'header' => 'Бесплатный порог',
        'class' => 'OnFlyEditField',
        'ajaxUrl' => Yii::app()->controller->createUrl('/order/orderDeliveryTypeItem/onflyedit'),
        'htmlOptions' => array('class' => 'span3'),
      ),
      array(
        'name' => 'always_free_delivery',
        'header' => 'Бесплатная доставка',
        'class' => 'JToggleColumn',
        'action' => '/order/orderDeliveryTypeItem/toggle',
      ),
      array(
        'name' => 'BProduct',
        'header' => 'Товары',
        'class' => 'BPopupColumn',
        'iframeAction' => '/product/product/index',
      ),
      array(
        'class' => 'BButtonColumn',
        'updateButtonUrl' => 'Yii::app()->controller->createUrl("/order/orderDeliveryTypeItem/update", array("id" => $data->primaryKey, "popup" => true))',
        'updateButtonOptions' => array('class' => 'update btn btn-primary btn-flat btn-xs fa fa-pencil ' . $updateButtonClass),
        'deleteButtonUrl' => 'Yii::app()->controller->createUrl("/order/orderDeliveryTypeItem/delete", array("id" => $data->primaryKey))',
      )
    );

    $grid = $this->controller->widget('BGridView', array(
      'dataProvider' => new CArrayDataProvider($this->items, array('pagination' => false)),
      'template' => "{buttons}\n{items}\n{pager}\n{scripts}",
      'filter' => $this->model,
      'buttonsTemplate' => 'order.views.orderDeliveryTypeItem._button_add',
      'columns' => $columns
    ));

    $this->registerUpdateScript($grid->id, $updateButtonClass);
  }

  private function registerUpdateScript($widgetId, $updateButtonClass)
  {
    Yii::app()->clientScript->registerScript($updateButtonClass.'_script', "
      jQuery(document).on('click', '.{$updateButtonClass}', function(e){
        e.preventDefault();
        assigner.open(this.href, {'updateGridId' : '{$widgetId}'});
      });
    ");
  }

  private function isAvailable()
  {
    return !$this->controller->popup && !$this->model->isNewRecord;
  }
}