<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\catalogExchange\handler;

use argilla\catalog\dto\Currency;
use argilla\catalog\dto\Product;
use argilla\catalog\dto\Unit;
use argilla\catalog\dto\SizeDictionary;
use argilla\ext\catalogExchange\command\ProductCommandFactory;
use argilla\ext\catalogExchange\data\DataValidator;
use argilla\ext\catalogExchange\data\IHandler;
use argilla\ext\catalogExchange\data\UrlMap;
use argilla\ext\catalogExchange\handler\storage\ProductDataStorage;
use argilla\ext\catalogExchange\repository\CurrencyRepository;
use argilla\ext\catalogExchange\repository\ProductDictionaryRepository;
use argilla\ext\catalogExchange\repository\ProductRepository;
use argilla\ext\reader\Bundle;
use argilla\ext\command\ICommand;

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

  public function __construct()
  {
    $this->validator = new DataValidator();
    $this->repository = new ProductRepository();
    $this->urlMap = new UrlMap();
    $this->urlMap->buildUrlMap($this->repository->getProducts($this->indexField, []));

    $this->productDictionaryRepository = new ProductDictionaryRepository();
    $this->productDataStorage = new ProductDataStorage();
    $this->productDataStorage->setData($this->productDictionaryRepository->getUnits());
    $this->productDataStorage->setData($this->productDictionaryRepository->getSizeDictionary());
    $currencyRepository = new CurrencyRepository();
    $this->productDataStorage->setData($currencyRepository->getCurrency());

    $this->commandFactory = new ProductCommandFactory();
  }

  public function createCommandList(Bundle $bundle)
  {
    $products = $this->createDTOList($bundle);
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
    function productIterator($newProducts, $currentProducts, $indexField)
    {
      foreach($newProducts as $product)
      {
        $index = $product->{$indexField};

        if( isset($currentProducts[$index]) )
        {
          $newProductData = $this->repository->extractDataByProduct($product);
          $currentProductData = $this->repository->extractDataByProduct($currentProducts[$index]);
          $productData = array_merge($currentProductData, $newProductData);
          $newProduct = $this->repository->createProductByData($productData);

          yield $newProduct;
        }
      }
    }

    return $this->commandFactory->createInsertProductCommand($this->repository, productIterator($newProducts, $currentProducts, $this->indexField));
  }

  /**
   * @param Product[] $currentProducts
   * @param Product[] $newProducts
   *
   * @return ICommand
   */
  protected function createInsertCommand($currentProducts, $newProducts)
  {
     function newProductIterator($newProducts, $currentProducts, $indexField){
      foreach($newProducts as $product)
      {
        $index = $product->{$indexField};
        if( isset($currentProducts[$index]) )
          continue;

        yield $product;
      }
    };

    return $this->commandFactory->createInsertProductCommand($this->repository, newProductIterator($newProducts, $currentProducts, $this->indexField));
  }

  protected function createRelatedDataInsertCommands()
  {
    $commands = [];

    function relatedDataIterator($newDatum)
    {
      foreach($newDatum as $item)
      {
        yield $item;
      }
    }

    foreach($this->productDataStorage->getNewData() as $dataType => $newDatum)
    {
      $commands[] = $this->commandFactory->createInsertProductDictionaryCommand($this->productDictionaryRepository, relatedDataIterator($newDatum));
    }

    return $commands;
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
    $product->syncId = $this->validator->clear($item[8]);
    $product->name = $this->validator->clear($item[4]);
    $product->priceRaw = $this->validator->price($item[5]);
    $product->visible = $this->validator->int($item[6]);
    $product->url = $this->urlMap->generateUrlByName($product->name);
    $product->length = $this->validator->float($item[3]);
    $product->width = $this->validator->float($item[9]);
    $product->rapport = $this->validator->float($item[10]);
    $product->articul = $product->name;

    $this->fillDictionary($product, 'unit', Unit::class, $this->validator->clear($item[7]));
    $this->fillDictionary($product, 'widthUnit', SizeDictionary::class, $this->validator->clear($item[11]));
    $this->fillDictionary($product, 'rapportUnit', SizeDictionary::class, $this->validator->clear($item[13]));
    $this->fillDictionary($product, 'lengthUnit', SizeDictionary::class, $this->validator->clear($item[12]));

    $currency = $this->validator->clear($item[2]);
    if( empty($currency) )
      $currency = 'Руб';
    $this->fillDictionary($product, 'currencyId', Currency::class, $currency);

    return $product;
  }

  private function fillDictionary(Product $product, $attribute, $class, $value)
  {
    if( empty($value) )
      return;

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
}