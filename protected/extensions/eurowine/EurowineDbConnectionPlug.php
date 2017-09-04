<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.eurowine.EurowineDbConntctionInterface');

class EurowineDbConnectionPlug implements EurowineDbConntctionInterface
{
  public function getWarehouses()
  {
    return [
      ['id' => 1, 'name' => 'Москва, в наличии'],
      ['id' => 2, 'name' => 'Москва, под заказ'],
    ];
  }

  public function getPrices($uidList = null)
  {
    $data = [
      ['id_assortment' => 1, 'price' => '2445.5300', 'price_old' => '5000.0000'],
      ['id_assortment' => 2, 'price' => '1345.0000', 'price_old' => '2000.0000'],
      ['id_assortment' => 3, 'price' => '1345.0000', 'price_old' => '2000.0000']
    ];

    return array_filter($data, function($item) use ($uidList) {
      return array_search($item['id_assortment'], $uidList) !== false;
    });
  }

  public function getRemainders($uidList = null)
  {
    $data = [
      ['id_assortment' => 1, 's_storage' => 1, 'res_count' => 4],
      ['id_assortment' => 2, 's_storage' => 1, 'res_count' => 66],
      ['id_assortment' => 3, 's_storage' => 1, 'res_count' => 42],
      ['id_assortment' => 1, 's_storage' => 2, 'res_count' => 1],
      ['id_assortment' => 2, 's_storage' => 2, 'res_count' => 0],
      ['id_assortment' => 3, 's_storage' => 2, 'res_count' => 3],
    ];

    return array_filter($data, function($item) use ($uidList) {
      return array_search($item['id_assortment'], $uidList) !== false;
    });
  }

  public function getProviders($uidList = null)
  {
    $data = [
      ['id' => 1, 's_storage' => 1, 'id_dialer' => 1, 'name' => 'ЭКСПОСЕРВИС'],
      ['id' => 2, 's_storage' => 2, 'id_dialer' => 2, 'name' => 'КЛАССИКА'],
      ['id' => 4, 's_storage' => 2, 'id_dialer' => 3, 'name' => 'МБГ'],
    ];

    if( is_null($uidList) )
      return $data;

    return array_filter($data, function($item) use ($uidList) {
      return array_search($item['id'], $uidList) !== false;
    });
  }
}