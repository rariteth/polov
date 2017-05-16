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
      ['id_assortment' => 1, 'code' => '00000008', 'price' => '2445.5300', 'price_old' => '5000.0000'],
      ['id_assortment' => 2, 'code' => '00000053', 'price' => '1345.0000', 'price_old' => '2000.0000'],
      ['id_assortment' => 3, 'code' => '00000054', 'price' => '1345.0000', 'price_old' => '2000.0000']
    ];

    return array_filter($data, function($item) use ($uidList) {
      return array_search($item['code'], $uidList) !== false;
    });
  }

  public function getRemainders($uidList = null)
  {
    $data = [
      ['id_assortment' => 1, 'code' => '00000008', 's_storage' => 1, 'res_count' => 4],
      ['id_assortment' => 2, 'code' => '00000053', 's_storage' => 1, 'res_count' => 66],
      ['id_assortment' => 3, 'code' => '00000054', 's_storage' => 1, 'res_count' => 42],
      ['id_assortment' => 1, 'code' => '00000008', 's_storage' => 2, 'res_count' => 1],
      ['id_assortment' => 2, 'code' => '00000053', 's_storage' => 2, 'res_count' => 0],
      ['id_assortment' => 3, 'code' => '00000054', 's_storage' => 2, 'res_count' => 3],
    ];

    return array_filter($data, function($item) use ($uidList) {
      return array_search($item['code'], $uidList) !== false;
    });
  }
}