<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\data\domain;

use argilla\catalog\dto\Product;
use argilla\ext\catalogExchange\data\DataValidator;
use argilla\ext\catalogExchange\data\IHandler;
use argilla\ext\catalogExchange\repository\ProductRepository;
use argilla\ext\catalogExchange\writer\action\IWriteAction;
use argilla\ext\catalogExchange\writer\action\WriterAction;
use argilla\ext\catalogExchange\writer\domain\ProductWriter;
use argilla\ext\reader\Bundle;

class ProductHandler implements IHandler
{
  /**
   * @var string Уникальное поле продукта sync_id или id
   */
  public $indexField = 'syncId';

  /**
   * @var DataValidator
   */
  private $validator;

  /**
   * @var ProductRepository
   */
  private $repository;

  public function __construct()
  {
    $this->validator = new DataValidator();
    $this->repository = new ProductRepository();
  }

  public function handleBundle(Bundle $bundle)
  {
    $products = $this->createDTOList($bundle);
    return $this->createWriterActions($products);
  }

  /**
   * @param $products
   *
   * @return IWriteAction[]
   */
  private function createWriterActions($products)
  {
    $indexList = $this->getIndexList($products);
    $currentProducts = $this->repository->getProducts($this->indexField, $indexList);

    $actions = [];
    $actions[] = $this->createUpdateAction($currentProducts, $products);
    $actions[] = $this->createInsertAction($currentProducts, $products);

    return array_filter($actions, function (IWriteAction $action){
      return !$action->isEmpty();
    });
  }

  /**
   * @param Product[] $currentProducts
   * @param Product[] $newProducts
   *
   * @return IWriteAction
   */
  protected function createUpdateAction($currentProducts, $newProducts)
  {
    $updateAction = new WriterAction(WriterAction::TYPE_UPDATE, ProductWriter::DATA_TYPE);
    foreach($newProducts as $product)
    {
      $index = $product->{$this->indexField};

      if( isset($currentProducts[$index]) )
      {
        $newProductData = $this->repository->extractDataByProduct($product);
        $currentProductData = $this->repository->extractDataByProduct($currentProducts[$index]);
        $productData = array_merge($currentProductData, $newProductData);
        $newProduct = $this->repository->createProductByData($productData);
        $updateAction->addItem($newProduct);
      }
    }

    return $updateAction;
  }

  protected function createInsertAction($currentProducts, $newProducts)
  {
    $insertAction = new WriterAction(WriterAction::TYPE_UPDATE, ProductWriter::DATA_TYPE);
    foreach($newProducts as $product)
    {
      $index = $product->{$this->indexField};
      if( isset($currentProducts[$index]) )
        continue;

      $product->url = 'generated and check unique';
      $insertAction->addItem($product);
    }

    return $insertAction;
  }

  private function createDTOList(Bundle $bundle)
  {
    $productsDTO = [];

    foreach($bundle->getItems() as $item)
    {
      $productsDTO[] = $this->createDTO($item);
    }

    return $productsDTO;
  }

  /**
   * @param $item
   *
   * @return Product
   */
  private function createDTO($item)
  {
    $product = new Product();

    $product->syncId = $this->validator->clear($item[7]);
    $product->name = $this->validator->clear($item[3]);
    $product->price = $this->validator->price($item[4]);
    $product->visible = $this->validator->int($item[5]);

    return $product;
  }

  /**
   * @param Product[] products
   *
   * @return array
   */
  private function getIndexList($products)
  {
    $indexList = [];

    foreach($products as $product)
    {

      if( isset($product->{$this->indexField}) )
      {
        $indexList[] = $product->{$this->indexField};
      }
    }

    return $indexList;
  }
}