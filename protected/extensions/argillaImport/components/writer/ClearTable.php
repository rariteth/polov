<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.helpers.SqlHelper');

class ClearTable
{
  public $clear = false;

  public $clearTables = array();

  protected $logger;

  public function __construct(LogService $logger)
  {
    $this->logger = $logger;
  }

  /**
   * @throws CDbException
   * @throws WarningException
   */
  public function clear()
  {
    if( $this->clear && !empty($this->clearTables) )
    {
      $this->logger->log('Очистка БД');
      $this->clearTables();
      $this->clear = false;
    }
  }

  /**
   * @throws CDbException
   * @throws WarningException
   */
  protected function clearTables()
  {
    foreach($this->clearTables as $table)
    {
      $table = SqlHelper::insertTablePrefix($table);
       if( !isset(Yii::app()->db->schema->tables[$table]) )
       {
         $this->logger->log('Таблица '.$table.' не найдена');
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
          throw new WarningException("Не удаллсь очистить таблицу ".$table);
      }

      $this->logger->log('Таблица '.$table.' очищена');
    }
  }

  /**
   * @throws CDbException
   */
  protected function clearParameterNames()
  {
    $builder = new CDbCommandBuilder(Yii::app()->db->getSchema());
    $builder->createSqlCommand("DELETE FROM `{{product_param_name}}` WHERE parent > 1")->execute();
    $builder->createSqlCommand("DELETE FROM `{{product_param_name}}` WHERE id > 2")->execute();
    $builder->createSqlCommand("ALTER TABLE `{{product_param_name}}` AUTO_INCREMENT = 3")->execute();
  }
}