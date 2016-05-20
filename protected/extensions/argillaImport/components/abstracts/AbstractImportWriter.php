<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Class AbstractImportWriter
 * @mixin CurrentTransactionBehavior
 */
abstract class AbstractImportWriter extends CComponent
{
  public $clear = false;

  public $clearTables = array();

  public $uniqueAttribute = 'articul';

  /**
   * @var ConsoleFileLogger
   */
  protected $logger;

  public function __construct(ConsoleFileLogger $logger)
  {
    $this->logger = $logger;
    $this->attachBehavior('currentTransactionBehavior', 'frontend.share.behaviors.CurrentTransactionBehavior');
  }

  public function beforeProcessNewFile()
  {
    $this->clear();
  }

  public function clear()
  {
    if( $this->clear && !empty($this->clearTables) )
    {
      $this->logger->log('Очистка БД');
      $this->clearTables();
      $this->clear = false;
    }
  }

  abstract public function writeAll(array $data);

  abstract public function writePartial(array $data);

  abstract public function showStatistics();

  protected function clearTables()
  {
    foreach($this->clearTables as $table)
    {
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

  protected function clearParameterNames()
  {
    $builder = new CDbCommandBuilder(Yii::app()->db->getSchema());
    $builder->createSqlCommand("DELETE FROM `{{product_param_name}}` WHERE parent > 1")->execute();
    $builder->createSqlCommand("DELETE FROM `{{product_param_name}}` WHERE id > 2")->execute();
    $builder->createSqlCommand("ALTER TABLE `{{product_param_name}}` AUTO_INCREMENT = 3")->execute();
  }
}