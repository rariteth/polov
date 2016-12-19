<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.AbstractDao');
/**
 * Class DaoUser
 */
class DaoUser extends AbstractDao
{
  const USER_TABLE = '{{user}}';

  public function getUserByAttributes($attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);
    return $this->getOneRecord(self::USER_TABLE, $criteria, false);
  }

  public function getUsersByAttributes($attributes, $cache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::USER_TABLE, $criteria, $cache), $indexBy);
  }
}