<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\image\repository;

use argilla\catalog\dto\ProductImage;
use argilla\import\component\IRepository;
use samdark\hydrator\Hydrator;
use Iterator;

class ProductImageRepository implements IRepository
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

  public function insertPart(Iterator $iterator)
  {
    $insertor = $this->dao->createInsertor(100);

    /**
     * @var ProductImage $item
     */
    foreach($iterator as $item)
    {
      $insertor->addAttributes($this->hydrator->extract($item));
    }

    $insertor->save(true);
  }

  /**
   * @param Iterator $iterator
   *
   * @throws \CDbException
   */
  public function updatePart(Iterator $iterator)
  {
    /**
     * @var ProductImage $item
     */
    foreach($iterator as $item)
    {
      $data = $this->hydrator->extract($item);
      $this->dao->updateImage($data, $item->id);
    }
  }
}