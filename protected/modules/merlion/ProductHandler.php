<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\modules\merlion;

use argilla\catalog\dto\Currency;
use argilla\catalog\dto\Product;
use argilla\catalog\dto\Unit;
use argilla\catalog\dto\SizeDictionary;
use argilla\import\product\command\ProductCommandFactory;
use argilla\import\component\data\DataValidator;
use argilla\import\component\UrlMap;
use argilla\import\product\handler\storage\ProductDataStorage;
use argilla\import\product\repository\CurrencyRepository;
use argilla\import\product\repository\ProductDictionaryRepository;
use argilla\import\product\repository\ProductRepository;
use argilla\core\command\ICommand;

class ProductHandler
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

  /**
   * @var ProductDictionaryRepository
   */
  private $productDictionaryRepository;

  private $urlMap;

  /**
   * @var ProductDataStorage
   */
  private $productDataStorage;

  private $commandFactory;

  private $dtoProductFactory;

  public function __construct(DtoProductFactoryInterface $dtoProductFactory)
  {
    $this->repository = new ProductRepository();
    $this->urlMap = new UrlMap();
    $this->urlMap->buildUrlMap($this->repository->getAllUrls());
    $this->dtoProductFactory = $dtoProductFactory;

    //$this->productDictionaryRepository = new ProductDictionaryRepository();
    $this->productDataStorage = new ProductDataStorage();
    //$this->productDataStorage->setData($this->productDictionaryRepository->getUnits());
    //$this->productDataStorage->setData($this->productDictionaryRepository->getSizeDictionary());
    $currencyRepository = new CurrencyRepository();
    $this->productDataStorage->setData($currencyRepository->getCurrency());

    $this->commandFactory = new ProductCommandFactory();
  }

  public function createCommandList(array $data)
  {
    $products = $this->createDTOList($data);
    $indexList = $this->getIndexList($products);
    $currentProducts = $this->repository->getProducts($this->indexField, $indexList);

    //Данные в справочники записываем раньше продуктов, что бы до записи продуктов получить id
    $commands = $this->createRelatedDataInsertCommands();

    $commands[] = $this->createUpdateCommand($currentProducts, $products);
    $commands[] = $this->createInsertCommand($currentProducts, $products);

    return $commands;
  }

  /**
   * @param Product[] $currentProducts
   * @param Product[] $newProducts
   *
   * @return ICommand
   */
  protected function createUpdateCommand($currentProducts, $newProducts)
  {
    return $this->commandFactory->createUpdateProductCommand($this->repository, $this->updateProductGenerator($newProducts, $currentProducts, $this->indexField));
  }

  /**
   * @param Product[] $currentProducts
   * @param Product[] $newProducts
   *
   * @return ICommand
   */
  protected function createInsertCommand($currentProducts, $newProducts)
  {
    return $this->commandFactory->createInsertProductCommand($this->repository, $this->insertProductGenerator($newProducts, $currentProducts, $this->indexField));
  }

  protected function createRelatedDataInsertCommands()
  {
    $commands = [];

    foreach($this->productDataStorage->getNewData() as $dataType => $newDatum)
    {
      $commands[] = $this->commandFactory->createInsertProductDictionaryCommand($this->productDictionaryRepository, new \ArrayIterator($newDatum));
    }

    return $commands;
  }

  private function createDTOList(array $data)
  {
    $productsDTO = [];

    foreach($data as $datum)
    {
      $productsDTO[] = $this->dtoProductFactory->create($datum);
    }

    return $productsDTO;
  }

  private function fillDictionary(Product $product, $attribute, $class, $value)
  {
    if( empty($value) )
    {
      $product->{$attribute} = 0;
      return;
    }

    $valueFromStorage = $this->productDataStorage->findByClass($class, $value);

    if( !$valueFromStorage )
    {
      $dictionary = new $class;
      $dictionary->name = $value;
      $product->{$attribute} = $dictionary;
      $this->productDataStorage->setData([$dictionary]);
    }
    else
    {
      $product->{$attribute} = $valueFromStorage;
    }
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

  protected function updateProductGenerator($newProducts, $currentProducts, $indexField)
  {
    foreach($newProducts as $product)
    {
      $index = $product->{$indexField};

      if( isset($currentProducts[$index]) )
      {
        $newProductData = $this->repository->extractDataByProduct($product);
        unset($newProductData['url']);
        $currentProductData = $this->repository->extractDataByProduct($currentProducts[$index]);
        $productData = array_merge($currentProductData, $newProductData);
        $newProduct = $this->repository->createProductByData($productData);

        yield $newProduct;
      }
    }
  }

  protected function insertProductGenerator($newProducts, $currentProducts, $indexField)
  {
    foreach($newProducts as $product)
    {
      $index = $product->{$indexField};
      if( isset($currentProducts[$index]) )
        continue;

      yield $product;
    }
  }
}