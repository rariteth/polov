<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.writer.*');

class CsvImageWriter extends Writer
{
  /**
   * @var ImageWriter $imageWriter
   */
  protected $imageWriter;

  /**
   * @var CsvImageWriterConfig $config
   */
  protected $config;

  public function init()
  {
    $this->imageWriter = new ImageWriter($this->logger);
    $this->imageWriter->setConfig($this->config);

    $this->productDaoBehavior = new DaoProductBehavior();
    $this->productDaoBehavior->init();
  }

  protected function prepareData(array $data)
  {
    $this->setLegacyProduct($data);

    return $data;
  }

  protected function writeItem(array $itemData)
  {
    $uniqueIndex = $itemData['product'][$this->config->getUniqueAttribute()];

    if( $oldProductData = Arr::get($this->legacyProducts, $uniqueIndex) )
    {
      $this->saveImage(Arr::get($itemData, 'images'), $oldProductData['id']);
    }
    else
    {
      throw new WarningException("Не удалосо найти продукт в базе");
    }
  }

  protected function saveImage($images, $productId)
  {
    $this->imageWriter->writeData($images, $productId);
  }

  public function report()
  {
  }
}