<?php
/**
 * Created by ostashev@shogo.ru (18.07.2018 16:05)
 */

namespace argilla\catalog\yml;

use argilla\catalog\yml\entity\Product;
use argilla\catalog\yml\repository\ProductReadRepository;
use CComponent;
use CDbCriteria;
use SplFileObject;
use XMLWriter;
use Yii;

class YandexXmlBuilder extends CComponent
{
  /** @var CDbCriteria */
  private $criteria;

  /** @var ProductReadRepository */
  private $productRepository;

  /** @var array */
  private $categoriesTree;

  /**
   * YandexXmlBuilder constructor.
   * @param CDbCriteria $criteria
   * @param ProductReadRepository $productRepository
   */
  public function __construct(CDbCriteria $criteria, ProductReadRepository $productRepository)
  {
    $this->criteria = $criteria;
    $this->productRepository = $productRepository;
  }


  public function exec(string $filePath)
  {
    $file = new SplFileObject($filePath, 'w+');
    $offersTemporaryFile = new SplFileObject(dirname($file->getRealPath()) . '/offers.' . $file->getBasename(), 'w+');
    $categoriesTemporaryFile = new SplFileObject(dirname($file->getRealPath()) . '/categories.' . $file->getBasename(), 'w+');

    $this->writeOffers($offersTemporaryFile);
    $this->writeCategories($categoriesTemporaryFile);

    $xml = new XMLWriter();
    $xml->openMemory();
    $xml->setIndent(true);
    $xml->startDocument('1.0', 'utf-8');
    $xml->text('<!DOCTYPE yml_catalog SYSTEM "shops.dtd">'.PHP_EOL);
    $xml->startElement('yml_catalog');
    $xml->writeAttribute('date', date('Y-m-d H:i'));
    $xml->startElement('shop');
    $xml->writeElement('name', Yii::app()->name);
    $xml->writeElement('company', Yii::app()->name);
    $xml->writeElement('url', Yii::app()->homeUrl);
    $xml->startElement('currencies');
    $xml->startElement('currency');
    $xml->writeAttribute('id', 'RUR');
    $xml->writeAttribute('rate', '1');
    $xml->endElement();
    $xml->endElement();
    $xml->startElement('delivery-options');
    $xml->startElement('option');
    $xml->writeAttribute('cost', 0);
    $xml->writeAttribute('days', 1);
    $xml->writeAttribute('order-before', 16);
    $xml->endElement();
    $xml->startElement('option');
    $xml->writeAttribute('cost', 400);
    $xml->writeAttribute('days', 1);
    $xml->writeAttribute('order-before', 16);
    $xml->endElement();
    $xml->endElement();
      $xml->writeRaw($categoriesTemporaryFile->fread($categoriesTemporaryFile->getSize()));
      $xml->writeRaw($offersTemporaryFile->fread($offersTemporaryFile->getSize()));
    $xml->endElement();
    $xml->endElement();
    $file->fwrite($xml->outputMemory(true));
  }


  private function writeOffers(SplFileObject $offersTemporaryFile)
  {
    $xml = new XMLWriter();
    $xml->openMemory();
    $xml->setIndent(true);
    $xml->startElement('offers');

    foreach ($this->productRepository->getProducts($this->criteria->condition, $this->criteria->params) as $model) {
      if ($model->assignments->partition === null && $model->getImage() === null) {
        continue;
      }

      $this->insertCategory($model);

      $this->yml($xml, $model)
        ->begin()
        ->url()
        ->price()
        ->oldPrice()
        ->currencyId()
        ->categoryId()
        ->picture()
        ->name()
        ->vendor()
        ->vendorCode()
        ->description()
        ->end();
    }
    $xml->endElement();

    $offersTemporaryFile->fwrite($xml->outputMemory(true));
    $offersTemporaryFile->rewind();
  }

  private function writeCategories(SplFileObject $categoriesTemporaryFile)
  {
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

    $categoriesTemporaryFile->fwrite($xml->outputMemory(true));
    $categoriesTemporaryFile->rewind();
  }

  private function insertCategory(Product $product)
  {
    if (!isset($this->categoriesTree[$product->getYmlCategoryId()])) {
      $this->categoriesTree[$product->getYmlCategoryId()] = [
        'id' => $product->getYmlCategoryId(),
        'name' => $product->assignments->partition->name,
        'items' => [],
      ];
    }
  }

  private function yml(XMLWriter $xml, Product $product)
  {
    return new YmlOfferBuilder($xml, $product);
  }
}