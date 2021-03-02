<?php

namespace argilla\ext\retailCrm\components;


use argilla\core\traits\Singleton;
use argilla\ext\retailCrm\components\api\RetailCrmApi;

/**
 * Class Dictionaries
 * @method static self getInstance()
 */
class Dictionaries
{
  use Singleton;

  /** @var RetailCrmApi */
  protected $api;

  protected function init()
  {
    $this->api = new RetailCrmApi(false, false);
  }

  public function getDeliveryListByTemplate($template = '{code} - {name}')
  {
    return $this->getTemplateList($template, $this->getDeliveryList());
  }

  public function getDeliveryList(): array
  {
    static $list;

    if (null === $list)
      $list = $this->api->getDeliveryList();

    return is_array($list) ? $list : [];
  }

  public function getPaymentListByTemplate($template = '{code} - {name}')
  {
    return $this->getTemplateList($template, $this->getPaymentList());
  }

  public function getPaymentList(): array
  {
    static $list;

    if (null === $list)
      $list = $this->api->getPaymentList();

    return is_array($list) ? $list : [];
  }

  public function getUnitListByTemplate($template = '{code} - {name}')
  {
    if( !env('RETAILCRM_ENABLED', false) )
      return [];

    return $this->getTemplateList($template, $this->getUnitList());
  }

  public function getUnitList(): array
  {
    static $list;

    if (null === $list)
      $list = $this->api->getUnitList();

    return is_array($list) ? $list : [];
  }

  protected function getTemplateList($template, $array)
  {
    return array_combine(array_keys($array), array_map(function (array $item) use($template) {
      return \ViewHelper::replace($template, [
        'code' => $item['code'],
        'name' => $item['name']
      ]);
    }, $array));
  }
}