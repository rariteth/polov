<?php
namespace argilla\ext\retailCrm\components;

use argilla\core\traits\Singleton;
use Arr;
use BActiveForm;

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
}