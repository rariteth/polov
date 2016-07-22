<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ReminderIterator extends AbstractSqlIterator
{
  protected $keys = array();

  /**
   * @param array $data
   */
  private function setKeys($data)
  {
    $this->keys = array();

    foreach($data as $item)
    {
      $this->keys[$item[$this->primaryKey]] = $item[$this->primaryKey];
    }
  }

  protected function clearCache()
  {

  }

  protected function afterFetchData()
  {

  }
}