<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\common;
use CPagination, CDbCriteria;
use FActiveDataProvider, Http404Exception;
use ProductList, FPagination;

class ElasticProductList extends ProductList
{
  /** @var CPagination */
  protected $elasticPagination;

  /**
   * @return CDbCriteria
   * @throws Http404Exception
   */
  public function getFilterCriteria()
  {
    if( $this->filteredCriteria == null )
    {
      $this->setOrder();

      $this->elasticPagination = $this->createElasticPagination();

      $filteredCriteria = clone $this->criteria;
      $filteredCriteria->condition .= ' AND t.visible = 1 AND a.visible = 1';
      /*$filteredCriteria->join .= 'JOIN `product_city` ON t.id = `product_city`.`product` ';
		$filteredCriteria->condition .= ' AND `city` = 5';*/

      if( $this->filters )
      {
        foreach($this->filters as $filter)
        {
          $filteredCriteria = $filter->apply($filteredCriteria, $this->elasticPagination);
          $this->elasticPagination->validateCurrentPage = true;
        }
      }

      $this->filteredCriteria = $filteredCriteria;
    }

    return $this->filteredCriteria;
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return FActiveDataProvider
   */
  protected function buildDataProvider(CDbCriteria $criteria)
  {
    $config = [
      'criteria' => $criteria,
      'pagination' => false
    ];

    $this->dataProvider = new FActiveDataProvider($this->getModelName(), $config);
    $this->dataProvider->setTotalItemCount($this->elasticPagination->getItemCount());

    $this->fetchContent();

    $this->dataProvider->getData();
    $this->dataProvider->setPagination($this->elasticPagination);
    $this->dataProvider->pagination->getCurrentPage();// Генерация 404 ошибок

    return $this->dataProvider;
  }

  /**
   * @return FPagination
   */
  protected function createElasticPagination()
  {
    /**
     *  @var \ProductController $controller
     */
    $controller = \Yii::app()->controller;
    $pageSize = $controller->getCurrentPageSize();
    $pagination = new FPagination();
    $pagination->validateCurrentPage = false;
    $pagination->setPageSize($pageSize);

    return $pagination;
  }

  protected function getModelName()
  {
    return 'Product';
  }
}