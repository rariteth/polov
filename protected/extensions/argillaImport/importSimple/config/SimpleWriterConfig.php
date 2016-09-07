<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class SimpleWriterConfig extends AbstractWriterConfig
{
  protected $table;

  protected $insertChunkSize = 1000;

  public function setTable($table)
  {
    $this->table = $table;
  }

  public function getTable()
  {
    return $this->table;
  }

  public function getInsertChunkSize()
  {
    return $this->insertChunkSize;
  }
}