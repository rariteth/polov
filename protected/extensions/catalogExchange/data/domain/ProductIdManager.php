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

  private $syncIdList;

  /**
   * @var Product
   */
  private $products;

  public function __construct()
  {
    $this->repository = new ProductRepository();
  }

  public function addSyncId($syncId)
  {
    $this->syncIdList[$syncId] = $syncId;
  }

  public function getIdBySyncId($syncId)
  {
    if( is_null($this->products) )
    {
      $this->products = $this->repository->getProducts('syncId', $this->syncIdList);
    }

    return $this->products[$syncId]->id;
  }
}