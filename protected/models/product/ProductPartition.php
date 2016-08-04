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
 * @property integer $visible
 */
class ProductPartition extends FActiveRecord
{
  const BIKE_ID = 1;

  const SERVICE_ID = 6;

  public function getShowcaseHashPath()
  {
    return 'partition/showcase'.$this->id;
  }
}