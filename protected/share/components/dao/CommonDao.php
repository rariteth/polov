<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.AbstractDao');

class CommonDao extends AbstractDao
{
  protected $table;

  public function __construct($table)
  {
    $this->table = $table;

    parent::__construct();
  }

  public function insertOrUpdate($keys, $data)
  {
    return parent::insertUpdate($this->table, $keys, $data);
  }

  public function getAll($attributes = [])
  {
    $criteria = parent::createCriteriaByAttributes($attributes);
    return parent::getAllRecords($this->table, $criteria);
  }

  public function getOne($attributes = [])
  {
    $criteria = parent::createCriteriaByAttributes($attributes);
    return parent::getOneRecord($this->table, $criteria);
  }
}