<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Пример подключения
 * <div>
 *  <?php $this->widget('offer.offerWidget', array('model' => $model))?>
 * </div>
 */
Yii::import('offer.models.*');
/**
 * Class OfferWidget
 */
class OfferWidget extends CWidget
{
  /**
   * @var BProduct $model
   */
  public $model;

  public $header = 'Опции';

  private $offers;

  public function init()
  {
    if( is_null($this->model) )
      throw new CHttpException(500, 'Укажите свойство model для виджета '.__CLASS__);


    if( $this->isAvailable() )
    {
      if( !is_null($this->model->offers) )
        $this->offers = $this->model->offers;
      else
        $this->offers = BOffer::model()->getByProductId($this->model->id);
    }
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
    $updateButtonClass = 'edit_offer_button';

    $getPrice = function ($data) {
      $price = PriceHelper::isNotEmpty($data->price) ? $data->price : "";

      if( PriceHelper::isNotEmpty($data->discount_percent) )
        $price .=  " (".$data->discount_percent."%)";
      return $price;
    };

    $offerColumns = array(
      array('name' => 'id', 'header' => '#'),
      array(
        'name' => 'position',
        'class' => 'OnFlyEditField',
        'ajaxUrl' => Yii::app()->controller->createUrl('offer/offer/onflyedit'),
        'header' => 'Позиция',
        'htmlOptions' => array('class' => 'span1'),
      ),
      array('name' => 'header', 'header' => 'Название'),
      array(
        'name' => 'price_raw',
        'class' => 'OnFlyEditField',
        'htmlOptions' => array('class' => 'span3', 'style' => 'width: 120px'),
        'header' => 'Цена в валюте (без скидки)',
        'ajaxUrl' => Yii::app()->controller->createUrl('offer/offer/onflyedit'),
        'gridUpdate' => true,
      ),

      array(
        'name' => 'price',
        'header' => 'Цена (руб)',
        'value' => $getPrice,
        'htmlOptions' => array('class' => 'span3', 'style' => 'width: 120px'),
        'class' => 'BConditionDataColumn',
        'columns' => array(
          array('class' => 'BDataColumn'),
          array('class' => 'OnFlyEditField', 'gridUpdate' => true, 'ajaxUrl' => Yii::app()->controller->createUrl('offer/offer/onflyedit')),
        ),
        'condition' => '$data->hasDiscount() || $data->asa("currencyBehavior") ? 0 : 1;'
      ),
      array(
        'name' => 'price_old',
        'header' => 'Старая цена (руб)',
        'value' => 'PriceHelper::isNotEmpty($data->price_old) ? $data->price_old : ""',
        'filter' => false,
        'htmlOptions' => array('class' => 'span3', 'style' => 'width: 120px'),
        'class' => 'BConditionDataColumn',
        'columns' => array(
          array('class' => 'BDataColumn'),
          array('class' => 'OnFlyEditField', 'gridUpdate' => true, 'ajaxUrl' => Yii::app()->controller->createUrl('offer/offer/onflyedit')),
        ),
        'condition' => '$data->hasDiscount() ? 0 : 1;'
      ),
      array(
        'name' => 'dump',
        'header' => 'Наличие',
        'value' => 'Arr::get(BProductDump::listData(), $data->dump, "")'
      ),
      array(
        'name' => 'availability_count',
        'class' => 'OnFlyEditField',
        'ajaxUrl' => Yii::app()->controller->createUrl('offer/offer/onflyedit'),
        'header' => 'В наличии (кол-во)',
        'htmlOptions' => array('class' => 'span1'),
      ),
      array(
        'name' => 'visible',
        'header' => 'Вид',
        'class' => 'JToggleColumn',
        'action' => 'offer/offer/toggle',
      ),
      array(
        'class' => 'BButtonColumn',
        'updateButtonUrl' => 'Yii::app()->controller->createUrl("offer/offer/update", array("id" => $data->primaryKey, "popup" => true))',
        'updateButtonOptions' => array('class' => 'update btn btn-primary btn-flat btn-xs fa fa-pencil ' . $updateButtonClass),
        'deleteButtonUrl' => 'Yii::app()->controller->createUrl("offer/offer/delete", array("id" => $data->primaryKey))'
      ),
    );

    $grid = $this->controller->widget('BGridView', array(
      'dataProvider' => new CArrayDataProvider($this->offers, array('pagination' => false)),
      'template' => "{buttons}\n{items}\n{pager}\n{scripts}",
      'filter' => $this->model,
      'buttonsTemplate' => 'offer.views._button_add_offer',
      'columns' => $offerColumns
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
    /** @var OfferModule $offerModule */
    $offerModule = Yii::app()->getModule('product')->getModule('offer');
    if( !$offerModule->enabled )
      return false;

    return !$this->controller->popup && !$this->model->isNewRecord;
  }
}