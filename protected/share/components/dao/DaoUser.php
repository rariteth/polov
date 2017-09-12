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

  const USER_PROFILE_TABLE = '{{user_profile}}';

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

  public function getUsersByCriteria(CDbCriteria $criteria, $cache = false, $indexBy = null)
  {
    return $this->indexData($this->getAllRecords(self::USER_TABLE, $criteria, $cache), $indexBy);
  }

  public function getUserProfile($attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getOneRecord(self::USER_PROFILE_TABLE, $criteria, false);
  }

  public function getUserProfileList($attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getAllRecords(self::USER_PROFILE_TABLE, $criteria, false);
  }

  public function getUserProfileListByCriteria(CDbCriteria $criteria)
  {
    return $this->getAllRecords(self::USER_PROFILE_TABLE, $criteria, false);
  }

  public function updateUserProfile($data, $attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->updateData(self::USER_PROFILE_TABLE, $data, $criteria);
  }

  public function updateUser($data, $attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->updateData(self::USER_TABLE, $data, $criteria);
  }
}