<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\data\domain;

use argilla\catalog\dto\Product;
use argilla\ext\catalogExchange\repository\ProductRepository;

class ProductIdManager
{
  private $repository;

  private $idList;

  /**
   * @var Product
   */
  private $products;

  private $indexField;

  public function __construct()
  {
    $this->repository = new ProductRepository();
    $this->setIndexField('syncId');
  }

  /**
   * @param $indexField поле таблицы product по которому будем искать id
   */
  public function setIndexField($indexField)
  {
    $this->indexField = $indexField;
  }

  public function add($indexValue)
  {
    $this->idList[$indexValue] = $indexValue;
  }

  public function getIdByFieldIndex($indexValue)
  {
    if( is_null($this->products) )
    {
      $this->products = $this->repository->getProducts($this->indexField, $this->idList);
    }

    return $this->products[$indexValue]->id;
  }
}