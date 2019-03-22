<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.SDbCommandBuilder');
/**
 * Class ManyRecordInserter
 */
class ManyRecordInserter extends CComponent
{
  const INSET_INTO_MODE = 'insetInto';

  const REPLACE_INTO_MODE = 'replaceInto';

  const INSERT_IGNORE_INTO_MODE = 'insertIgnoreInto';

  protected $mode;

  /**
   * @var CDbCommandBuilder
   */
  private $builder;

  private $data = array();

  private $table;

  private $insertChunkSize;

  public function __construct($table, $insertChunkSize = 25000, $mode = self::INSET_INTO_MODE, CDbConnection $dbConnection = null)
  {
    if( !$dbConnection )
      $dbConnection = Yii::app()->db;

    $this->table = $table;
    $this->insertChunkSize = $insertChunkSize;
    $this->builder = new SDbCommandBuilder($dbConnection->schema);
    $this->mode = $mode;
  }

  public function addAttributes($attributes)
  {
    $this->data[] = $attributes;
  }

  public function setAttributesList($attributesList)
  {
    $this->data = $attributesList;
  }

  /**
   * @param bool $writeNow = false
   *
   * @return int $count
   */
  public function save($writeNow = false)
  {
    if( empty($this->data) )
    {
      $this->onSave(new CEvent($this, array('count' => 0)));
      return 0;
    }

    if( count($this->data) >= $this->insertChunkSize || $writeNow )
    {
      $command = $this->createCommand($this->table, $this->data);
      $count = $command->query()->count();

      $this->data = array();
      $this->onSave(new CEvent($this, array('count' => $count)));

      return $count;
    }

    return 0;
  }

  public function onSave(CEvent $event)
  {
    $this->raiseEvent('onSave', $event);
  }

  /**
   * @param $table
   * @param $data
   *
   * @return CDbCommand
   * @throws Exception
   */
  protected function createCommand($table, $data)
  {
    switch($this->mode)
    {
      case self::INSET_INTO_MODE:
        return $this->builder->createMultipleInsertCommand($table, $data);
      break;

      case self::REPLACE_INTO_MODE:
        return $this->builder->createMultipleInsertReplaceCommand($table, $data);
      break;

      case self::INSERT_IGNORE_INTO_MODE:
        return $this->builder->createMultipleInsertIgnoreCommand($table, $data);
      break;
    }

    throw new Exception('Не низвестный тип вставки '.$this->mode);
  }
}