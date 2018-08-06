<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\imageExchange\repository;

use argilla\catalog\dto\ProductImage;
use samdark\hydrator\Hydrator;

class ProductImageRepository
{
  private $dao;

  private $hydrator;

  public function __construct()
  {
    $this->dao = new \DaoProductImage();

    $this->hydrator = new Hydrator([
     'id' => 'id',
     'parent' => 'parent',
     'name' => 'name',
     'notice' => 'notice',
     'position' => 'position',
     'type' => 'type'
    ]);
  }

  /**
   * @param $attributes
   *
   * @return ProductImage[]
   */
  public function getProductImageAll($attributes)
  {
    $productImages = [];

    $imageDataList = $this->dao->getImagesByAttributes($attributes);

    foreach($imageDataList as $item)
    {
      $productImages[] = $this->hydrator->hydrate($item, ProductImage::class);
    }

    return $productImages;
  }

  public function insert(ProductImage $productImage)
  {

  }
}