<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class SDbCommandBuilder extends CDbCommandBuilder
{
  public function createMultipleInsertReplaceCommand($table, array $data)
  {
    $templates = array('main' => 'REPLACE INTO {{tableName}} ({{columnInsertNames}}) VALUES {{rowInsertValues}}');

    return $this->composeMultipleInsertCommand($table, $data, $templates);
  }

  public function createMultipleInsertIgnoreCommand($table, array $data)
  {
    $templates = array('main' => 'INSERT IGNORE INTO {{tableName}} ({{columnInsertNames}}) VALUES {{rowInsertValues}}');

    return $this->composeMultipleInsertCommand($table, $data, $templates);
  }
}