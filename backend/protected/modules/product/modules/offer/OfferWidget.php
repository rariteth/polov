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
        'name' => 'price',
        'header' => 'Цена',
        'class' => 'OnFlyEditField',
        'ajaxUrl' => Yii::app()->controller->createUrl('offer/offer/onflyedit'),
        'htmlOptions' => array('class' => 'span2'),
      ),
      array(
        'name' => 'price_old',
        'header' => 'Старая цена',
        'class' => 'OnFlyEditField',
        'ajaxUrl' => Yii::app()->controller->createUrl('offer/offer/onflyedit'),
        'htmlOptions' => array('class' => 'span2'),
      ),
      array(
        'name' => 'dump',
        'header' => 'Наличие',
        'value' => 'Arr::get(BProductDump::listData(), $data->dump, "")'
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