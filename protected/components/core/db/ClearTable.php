<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\db;

use Yii, CDbCommandBuilder, WarningException, CDbException;
use SqlHelper, LogService;

Yii::import('share.helpers.SqlHelper');
Yii::import('share.components.LogService.php');

class ClearTable
{
  public $tablesList = array();

  protected $logger;

  /**
   * ClearTable constructor.
   *
   * @param LogService $logger
   */
  public function __construct($logger = null)
  {
    $this->logger = $logger;
  }

  public function setTablesList(array $tablesList)
  {
    $this->tablesList = array_map(function ($value) {
      return strpos($value, '{{') === false ? '{{'.$value.'}}' : $value;
    }, $tablesList);
  }

  /**
   * @throws CDbException
   * @throws WarningException
   */
  public function clear()
  {
    if( !empty($this->tablesList) )
    {
      $this->log('Очистка БД');
      $this->clearTables();
    }
  }

  /**
   * @throws WarningException
   * @throws CDbException
   */
  protected function clearTables()
  {
    foreach($this->tablesList as $table)
    {
      $table = SqlHelper::insertTablePrefix($table);
       if( !isset(Yii::app()->db->schema->tables[$table]) )
       {
         $this->log('Таблица '.$table.' не найдена');
         continue;
       }

      if( strpos($table, 'product_param_name') !== false )
      {
        $this->clearParameterNames();
      }
      else
      {
        $command = Yii::app()->db->createCommand(Yii::app()->db->schema->truncateTable($table));
        if( $command->execute() )
        {
          throw new WarningException("Не удаллсь очистить таблицу ".$table);
        }
      }

      $this->log('Таблица '.$table.' очищена');
    }
  }

  /**
   * @throws CDbException
   * @throws CDbException
   */
  protected function clearParameterNames()
  {
    $builder = new CDbCommandBuilder(Yii::app()->db->getSchema());
    $builder->createSqlCommand("DELETE FROM `{{product_param_name}}` WHERE parent > 1")->execute();
    $builder->createSqlCommand("DELETE FROM `{{product_param_name}}` WHERE id > 2")->execute();
    $builder->createSqlCommand("ALTER TABLE `{{product_param_name}}` AUTO_INCREMENT = 3")->execute();
  }

  private function log($message)
  {
    if( $this->logger )
      $this->logger->log($message);
  }
}