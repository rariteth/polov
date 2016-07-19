<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class DaoNewsBehavior extends AbstractDaoBehavior
{
  const NEWS_TABLE = '{{news}}';

  public function insertNews(array $data)
  {
    return $this->insertData(self::NEWS_TABLE, $data);
  }
}