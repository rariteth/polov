<?php

namespace argilla\ext\retailCrm\components;

use argilla\core\traits\Singleton;
use argilla\ext\retailCrm\components\api\RetailCrmApi;
use argilla\order\entity\Order;
use argilla\order\repository\OrderRepository;
use Arr;
use BActiveForm;
use Yii;

/**
 * Class RetailCrmHelper
 * @method static RetailCrmHelper getInstance()
 * @mixin Singleton
 */
class RetailCrmHelper
{
  use Singleton;

  const PRODUCT_PREFIX = '';

  const OFFER_PREFIX = '';

  public function createProductId($id)
  {
    return self::PRODUCT_PREFIX.$id;
  }

  public function createOfferId($id)
  {
    return self::OFFER_PREFIX.$id;
  }

  public function mergeGridColumn(&$columns, $index, $filter = null)
  {
    if( !env('RETAILCRM_ENABLED') )
      return;

    Arr::insertAfter($columns, 'reatilcrm_code', [
      'name' => 'retailcrm_code',
      'htmlOptions' => array('class' => 'span2'),
      'filter' => $filter,
      'type' => 'html',
      'value' => 'empty($data->retailcrm_code) ? "" : (isset($this->filter[$data->retailcrm_code]) ? $this->filter[$data->retailcrm_code] : "<span style=\"color:#ff0000\">[{$data->retailcrm_code}] НЕИЗВЕСТНЫЙ КОД</span>")',
    ], $index);
  }

  public function mergeGridColumnSend(&$columns, $index)
  {
    if( !env('RETAILCRM_ENABLED') )
      return;

    Arr::insertAfter($columns, 'retail_crm_id', [
      'name' => 'retail_crm_id',
      'header' => 'RetailCrm Id',
      'class' => 'BConditionDataColumn',
      'htmlOptions' => ['class' => 'button-column'],
      'columns' => [
        [
          'class' => 'CLinkColumn',
          'urlExpression' => 'Yii::app()->createUrl("order/orderRetailCrmStatus/SendToRetail", ["id" => $data->id])',
          'labelExpression' => '',
          'linkHtmlOptions' => [
            'class' => 'update btn btn-primary btn-flat btn-xs fa fa-send',
            'rel' => 'tooltip',
            //'target' => '_blank',
            'title' => 'Отправить заказ в RetailCrm'
          ],
        ],
        [
          'class' => 'CLinkColumn',
          'linkHtmlOptions' => ['target' => '_blank'],
          'urlExpression' => '$data->retail_crm_url',
          'labelExpression' => '"$data->retail_crm_id"'
        ],
      ],
      'condition' => '($data->retail_crm_id) ? 1 : 0;'
    ], $index);
  }

  public function fromElement(BActiveForm $form, $model, $list, $htmlOptions = [])
  {
    if( !env('RETAILCRM_ENABLED') )
      return '';

    if( !empty($model->retailcrm_code) && !isset($list[$model->retailcrm_code]) )
    {
      $list = array_merge([$model->retailcrm_code => "[{$model->retailcrm_code}] НЕВЕРНЫЙ КОД"], $list);
    }

    return $form->dropDownListDefaultRow($model, 'retailcrm_code', $list, $htmlOptions);
  }

  public function sendOrderToRetail(Order $order)
  {
    $isFrontend = Yii::app()->params['mode'] == 'frontend';
    $retailCrmManager = new RetailCrmApi($isFrontend, false, $isFrontend);
    $retailCrmManager->createOrder($order);

    if( $order->getRetailCrmId() )
    {
      $repository = new OrderRepository();
      $repository->updateOrder($order);
    }
  }
}