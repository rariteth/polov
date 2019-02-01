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
class ProductOfferParam extends SActiveRecord
{
  const SIZE_PRODUCER_BIKES_OFFER = 305;

  const SIZE_UNIVERSAL_BIKES_OFFER = 304;

  const HEIGHT_FROM_BIKES_OFFER = 307;

  const HEIGHT_TO_BIKES_OFFER = 308;

  const SIZE_PRODUCER_ACTIVE_REST = 320; // Размер_производителя активный отдых

  const SIZE_UNIVERSAL_ACTIVE_REST = 322; // Размер_универсал активный отдых

  const SIZE_PRODUCER_CLOTHES_AND_REST = 333; // Размер_производителя активный отдых

  const SIZE_UNIVERSAL_CLOTHES_AND_REST = 334; // Размер_универсал одежда и обувь
}