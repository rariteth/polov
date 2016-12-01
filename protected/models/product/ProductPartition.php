<?php
/**
 * @author Alexey Tatarivov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.models
 *
 * @method static ProductPartition model(string $class = __CLASS__)
 *
 * @property string $id
 * @property integer $position
 * @property string $url
 * @property string $name
 * @property string $img
 * @property string $notice
 * @property string $text_delivery_card
 * @property string $text_delivery_list
 * @property string $features
 * @property integer $visible
 */
class ProductPartition extends FActiveRecord
{
  const BIKE_ID = 1;

  const SERVICE_ID = 6;

  const ID_BIKES = 1;

  const ID_ACTIVE = 2;

  const ID_TOURISM = 3;

  const ID_FITNESS = 4;

  const ID_WINTER = 5;

  const SYNC_ID_BIKES = 'aad5723f-92e3-4dce-a7d1-681e1c34af55';

  const SYNC_ID_ACTIVE = 'ff7310d7-2a90-4951-946c-db5d55a53b16';

  const SYNC_ID_TOURISM = '3bdd897e-dac7-4ddb-9fc9-f5df45381d52';

  const SYNC_ID_FITNESS = 'aefd82a7-9d85-42c1-85bd-7fef40f33bfe';

  const SYNC_ID_WINTER = '2091104e-d85e-4c44-96a1-6087c3f9be26';

  public function getShowcaseHashPath()
  {
    return 'partition/showcase'.$this->id;
  }

  public function isBikes()
  {
    return $this->id == self::BIKE_ID;
  }

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);
    return [
      'condition' => $alias.'.visible = 1',
    ];
  }
}