<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\score\components;

use AbstractDao;

class DaoScore extends AbstractDao
{
  const ADD_FOR_ORDER = 1;

  const CHARGE_FOR_ORDER = 2;

  const RESTORE_CHARGED_FOR_ORDER = 3;

  const RESTORE_ADDED_FOR_ORDER = 4;

  const BURNT_SCORE = 5;

  const CORRECTED_BY_MANAGER = 6;

  const USER_SCORE_TABLE = '{{user_score}}';

  const USER_SCORE_EVENT_TABLE = '{{user_score_event}}';

  public function add($data)
  {
    return $this->insertData(self::USER_SCORE_TABLE, $data);
  }

  public function getAllScoreRecordsByCriteria(\CDbCriteria $criteria)
  {
    return $this->indexData($this->getAllRecords(self::USER_SCORE_TABLE, $criteria, true), 'id');
  }

  public function getAllScoreRecords($attributes)
  {
    return $this->getAllScoreRecordsByCriteria($this->createCriteriaByAttributes($attributes));
  }

  public function getScoreRecord($attributes = [])
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getOneRecord(self::USER_SCORE_TABLE, $criteria, true);
  }

  public function getEvents($attributes = [])
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::USER_SCORE_EVENT_TABLE, $criteria, true), 'id');
  }

  public function getEvent($attributes = [])
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getOneRecord(self::USER_SCORE_EVENT_TABLE, $criteria);
  }

  public function updateScore($data, $attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return parent::updateData(self::USER_SCORE_TABLE, $data, $criteria);
  }
}