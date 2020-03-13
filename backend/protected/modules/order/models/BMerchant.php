<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2019 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BMerchant model(string $class = __CLASS__)
 *
 * @property string $id
 * @property string $name
 * @property string $description
 * @property string $code
 * @property string $shop_id
 * @property string $api_key
 */
class BMerchant extends Merchant
{
  use BackendActiveRecordTrait;

  /**
  * @param CDbCriteria $criteria
  *
  * @return CDbCriteria
  */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('id', $this->id, true);
    $criteria->compare('name', $this->name, true);
    $criteria->compare('description', $this->description, true);
    $criteria->compare('code', $this->code, true);
    $criteria->compare('shop_id', $this->shop_id, true);
    $criteria->compare('api_key', $this->api_key, true);

    return $criteria;
  }
}