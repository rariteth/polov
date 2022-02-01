<?php
/**
 * Created by ostashev@shogo.ru (18.07.2018 16:05)
 */

namespace argilla\catalog\yml;

use argilla\catalog\yml\entity\Product;
use argilla\catalog\yml\repository\ProductReadRepository;
use CComponent;
use CDbCriteria;
use CUrlManager;
use XMLWriter;
use Yii;

class YandexXmlBuilder extends CComponent
{
  /** @var CDbCriteria */
  protected $criteria;

  /** @var ProductReadRepository */
  protected $productRepository;

  /** @var array */
  protected $categoriesTree = [];

  /** @var CUrlManager */
  protected $urlManager;

  /**
   * YandexXmlBuilder constructor.
   * @param CDbCriteria $criteria
   * @param ProductReadRepository $productRepository
   * @param CUrlManager $urlManager
   */
  public function __construct(CDbCriteria $criteria, ProductReadRepository $productRepository, CUrlManager $urlManager)
  {
    $this->criteria = $criteria;
    $this->productRepository = $productRepository;
    $this->urlManager = $urlManager;
  }


  public function exec(string $filePath)
  {
    $i = pathinfo($filePath);
    $offersTemporaryFilePath = $i['dirname'] . '/' . $i['filename'] . '.offers.xml';
    $categoriesTemporaryFilePath = $i['dirname'] . '/' . $i['filename'] . '.categories.xml';

    $this->writeOffers($offersTemporaryFilePath);
    $this->writeCategories($categoriesTemporaryFilePath);

    $file = fopen($filePath, 'w+');

    $xml = new XMLWriter();
    $xml->openMemory();
    $xml->setIndent(true);
    $xml->startDocument('1.0', 'utf-8');
    $xml->text('<!DOCTYPE yml_catalog SYSTEM "shops.dtd">'.PHP_EOL);
    $xml->startElement('yml_catalog');
    $xml->writeAttribute('date', date('Y-m-d H:i'));
    $xml->startElement('shop');
    $xml->writeElement('name', env('APP_NAME'));
    $xml->writeElement('company', env('APP_NAME'));
    $xml->writeElement('url', env('APP_BASE_URL'));
    $xml->startElement('currencies');
      $xml->startElement('currency');
        $xml->writeAttribute('id', 'RUR');
        $xml->writeAttribute('rate', '1');
      $xml->endElement();
    $xml->endElement();
    $xml->startElement('delivery-options');
      $xml->startElement('option');
        $xml->writeAttribute('cost', 500);
        $xml->writeAttribute('days', 32);
        $xml->writeAttribute('order-before', 16);
      $xml->endElement();
    $xml->endElement();
    fwrite($file, $xml->outputMemory(true));

      stream_copy_to_stream(fopen($categoriesTemporaryFilePath, 'r'), $file);
      stream_copy_to_stream(fopen($offersTemporaryFilePath, 'r'), $file);

    $xml->endElement();
    $xml->endElement();
    fwrite($file, $xml->outputMemory(true));
    fclose($file);
  }
  
  
  protected function writeOffers(string $filePath)
  {
    $handle = fopen($filePath, 'w+');

    $xml = new XMLWriter();
    $xml->openMemory();
    $xml->setIndent(true);
    $xml->startElement('offers');

    foreach ($this->productRepository->getProducts($this->criteria->condition, $this->criteria->params) as $model) {
      if ($model->assignments->partition === null) {
        continue;
      }

      $this->insertCategory($model);

      $this->yml($xml, $model, $this->urlManager)
        ->begin()
        ->url(true)
        ->price()
        ->oldPrice()
        ->currencyId()
        ->categoryId()
        ->marketCategory()
        ->picture()
        ->name()
        ->vendor()
        ->vendorCode()
        ->description()
        ->delivery()
        ->pickup()
        ->store()
        ->deliveryOptions()
        ->salesNotes()
        ->rec()
        ->end();
    }
    $xml->endElement();

    fwrite($handle, $xml->outputMemory(true));
    fclose($handle);
  }

  protected function writeCategories(string $filePath)
  {
    $handle = fopen($filePath, 'w+');

    $xml = new \XMLWriter();
    $xml->openMemory();
    $xml->setIndent(true);
    $xml->startElement('categories');

    foreach ($this->categoriesTree as $partition) {
      $xml->startElement('category');
      $xml->writeAttribute('id', $partition['id']);
      $xml->writeRaw($partition['name']);
      $xml->endElement();
    }

    $xml->endElement();

    fwrite($handle, $xml->outputMemory(true));
    fclose($handle);
  }
  
  protected function insertCategory(Product $product)
  {
    if (!isset($this->categoriesTree[$product->getYmlCategoryId()])) {
      $this->categoriesTree[$product->getYmlCategoryId()] = [
        'id' => $product->getYmlCategoryId(),
        'name' => $product->assignments->partition->name,
        'items' => [],
      ];
    }
  }
  
  protected function yml(XMLWriter $xml, Product $product, CUrlManager $urlManager)
  {
    return new YmlOfferBuilder($xml, $product, $urlManager);
  }
}