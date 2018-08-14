<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ElasticProductList extends ProductList
{
  /** @var FPagination */
  protected $elasticPagination;

  /**
   * @return CDbCriteria
   * @throws Http404Exception
   */
  public function getFilterCriteria()
  {
    if( $this->filteredCriteria == null )
    {
      //$this->init();
      $this->setOrder();

      $this->elasticPagination = $this->createElasticPagination();

      $filteredCriteria = clone $this->criteria;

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
   * @throws CException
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
    if($this->pagination == false)
      return $this->pagination;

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