<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\filter\components\count;

use argilla\elasticSearch\facet\ElasticSearchProduct;
use CDbCriteria, Exception, Http404Exception;
use SqlHelper;

class ElasticFilterCounter extends AbstractFilterCounter
{
  private $countList;

  private $totalCount;

  private $idList;

  /**
   * @throws Http404Exception
   */
  public function count()
  {
    $ESProduct = new ElasticSearchProduct();

    try
    {
      list($countList, $idList, $totalCount) = $ESProduct->getAmounts($this->actionCriteria, $this->filter->getState(), $this->offset, $this->size);
    }
    catch(Exception $e)
    {
      if( !YII_DEBUG )
      {
        if( strpos($e->getMessage(), 'all shards failed') !== false )
        {
          throw new Http404Exception();
        }
      }

      throw $e;
    }

    $this->countList = $countList;
    $this->idList = $idList;
    $this->totalCount = $totalCount;
  }

  public function getFilteredCriteria()
  {
    $criteria = new CDbCriteria();
    SqlHelper::setFastInCondition($criteria, 't.id', $this->idList, SqlHelper::INT_TYPE);
    $criteria->order = "FIND_IN_SET(t.id, '".implode(',', $this->idList)."')";

    return $criteria;
  }

  public function getCountList()
  {
    return $this->countList;
  }

  public function getTotalCount()
  {
    return $this->totalCount;
  }
}