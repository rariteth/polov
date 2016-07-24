<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ProductSqlIterator extends AbstractSqlIterator
{
  public function __construct(CDbCriteria $criteria, $table = DaoProductBehavior::PRODUCT_TABLE, $chunkSize = 1000)
  {
    parent::__construct($criteria, $table, $chunkSize);
  }

  public function afterFetchData()
  {
    // TODO: Implement afterFetchData() method.
  }

  public function clearCache()
  {
    // TODO: Implement clearCache() method.
  }

  public function run()
  {
    foreach($this as $element)
    {

    }
  }
}