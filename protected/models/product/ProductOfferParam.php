<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Class ProductOfferParam
 *
 * @property integer $id
 * @property integer $param_id
 * @property integer $offer_id
 * @property integer $variant_id
 * @property string $value
 */
class ProductOfferParam extends FActiveRecord
{
  const SIZE_PRODUCER = 15;

  const SIZE_UNIVERSAL = 16;
}