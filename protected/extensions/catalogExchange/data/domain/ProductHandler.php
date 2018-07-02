<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\catalogExchange\data\domain;

use argilla\catalog\dto\Currency;
use argilla\catalog\dto\Dictionary;
use argilla\catalog\dto\Product;
use argilla\catalog\dto\RapportUnit;
use argilla\catalog\dto\Unit;
use argilla\catalog\dto\SizeDictionary;
use argilla\ext\catalogExchange\data\DataValidator;
use argilla\ext\catalogExchange\data\IHandler;
use argilla\ext\catalogExchange\data\UrlMap;
use argilla\ext\catalogExchange\repository\CurrencyRepository;
use argilla\ext\catalogExchange\repository\ProductDictionaryRepository;
use argilla\ext\catalogExchange\repository\ProductRepository;
use argilla\ext\catalogExchange\repository\UnitRepository;
use argilla\ext\catalogExchange\writer\action\IWriteAction;
use argilla\ext\catalogExchange\writer\action\WriterAction;
use argilla\ext\catalogExchange\writer\domain\ProductWriter;
use argilla\ext\catalogExchange\writer\domain\ProductDictionaryWriter;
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

  private $urlMap;

  /**
   * @var ProductDataStorage
   */
  private $productDataStorage;

  public function __construct()
  {
    $this->validator = new DataValidator();
    $this->repository = new ProductRepository();
    $this->urlMap = new UrlMap();
    $this->urlMap->buildUrlMap($this->repository->getProducts($this->indexField, []));

    $dictionaryRepository = new ProductDictionaryRepository();
    $this->productDataStorage = new ProductDataStorage();
    $this->productDataStorage->setData($dictionaryRepository->getUnits());
    $this->productDataStorage->setData($dictionaryRepository->getSizeDictionary());
    $currencyRepository = new CurrencyRepository();
    $this->productDataStorage->setData($currencyRepository->getCurrency());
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

    //Данные в справочники записываем раньше продуктов, что бы до записи продуктов получить id
    $actions = $this->createRelatedDataInsertAction();

    $actions[] = $this->createUpdateAction($currentProducts, $products);
    $actions[] = $this->createInsertAction($currentProducts, $products);

    return array_filter($actions, function (IWriteAction $action) {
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

      $insertAction->addItem($product);
    }

    return $insertAction;
  }

  protected function createRelatedDataInsertAction()
  {
    $actions = [];

    foreach($this->productDataStorage->getNewData() as $dataType => $newDatum)
    {
      $insertAction = new WriterAction(WriterAction::TYPE_INSERT, ProductDictionaryWriter::DATA_TYPE);
      foreach($newDatum as $item)
      {
        $insertAction->addItem($item);
      }
      $actions[] = $insertAction;
    }

    return $actions;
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
    $product->url = $this->urlMap->generateUrlByName($product->name);
    $product->length = $this->validator->float($item[2]);
    $product->width = $this->validator->float($item[8]);
    $product->rapport = $this->validator->float($item[9]);
    $product->articul = $product->name;

    $this->fillDictionary($product, 'unit', Unit::class, $this->validator->clear($item[6]));
    $this->fillDictionary($product, 'widthUnit', SizeDictionary::class, $this->validator->clear($item[10]));
    $this->fillDictionary($product, 'rapportUnit', SizeDictionary::class, $this->validator->clear($item[12]));
    $this->fillDictionary($product, 'lengthUnit', SizeDictionary::class, $this->validator->clear($item[11]));

    $currency = $this->validator->clear($item[1]);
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