<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.AbstractSqlIterator');
Yii::import('frontend.share.components.dao.DaoProduct');

class ProductSqlIterator extends AbstractSqlIterator
{
  public function __construct(CDbCriteria $criteria, $table = DaoProduct::PRODUCT_TABLE, $chunkSize = 1000)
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