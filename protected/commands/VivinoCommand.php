<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class VivinoCommand extends CConsoleCommand
{
  /** @var  string */
  private $host;

  /** @var  string */
  private $directory;

  /** @var  \argilla\catalog\repository\ProductRepository */
  private $repository;

  /** @var  XMLWriter */
  private $writer;

  public function actionIndex()
  {
    $this->start();
    foreach($this->repository->findProducts(['where' => 'visible = 1 and dump != 0']) as $product)
    {
      if((int)$product->section->id == 1)
      {
        $this->writeProduct($product);
      }
    }
    $this->end();
  }

  protected function start()
  {
    $this->writer->openMemory();
    $this->writer->startDocument('1.0', 'UTF-8');
    $this->writer->setIndent(true);
    $this->writer->startElement('vivino-product-list');
  }

  protected function writeProduct(\argilla\catalog\dto\Product $product)
  {
    $this->writer->startElement('product');

    $this->writer->writeElement('product-name', $product->name);

    $this->writer->writeElement('price', $product->price);

    $this->writer->writeElement('link', $this->host . $product->url . '/');

    $this->writer->startElement('bottles');
    $this->writer->writeAttribute('size', $product->getVolumeEn());
    $this->writer->writeRaw(1);
    $this->writer->endElement();

    $this->writer->endElement();
  }

  protected function end()
  {
    $this->writer->endElement();
    $this->writer->endDocument();
    file_put_contents($this->directory . '/vivino.xml', $this->writer->flush(true));
  }


  protected function beforeAction($action, $params)
  {
    Yii::import('frontend.share.helpers.Arr');
    $this->host = 'https://kupimvamvino.ru/';
    $this->directory = realpath(Yii::getPathOfAlias('frontend') . '/../');
    $this->repository = new \argilla\catalog\repository\ProductRepository(Yii::app()->db);
    $this->writer = new XMLWriter();
    return parent::beforeAction($action, $params);
  }
}