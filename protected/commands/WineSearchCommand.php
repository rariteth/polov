<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class WineSearchCommand extends CConsoleCommand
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
      $this->writeProduct($product);
    }
    $this->end();
  }

  protected function start()
  {
    $this->writer->openMemory();
    $this->writer->startDocument('1.0', 'UTF-8');
    $this->writer->setIndent(true);
    $this->writer->startElement('wine-searcher-datafeed');
    $this->writer->startElement('wine-list');
  }

  protected function writeProduct(\argilla\catalog\dto\Product $product)
  {
    $this->writer->startElement('wine');

    $this->writer->writeElement('wine-name', $product->name);

    $this->writer->writeElement('price', $product->price);

    $this->writer->writeElement('link', $this->host . $product->url . '/');

    if(isset($product->year, $product->year->name))
      $this->writer->writeElement('vintage', $product->year->name);

    $this->writer->writeElement('bottle-size', $product->getVolumeEn());

    $this->writer->endElement();
  }

  protected function end()
  {
    $this->writer->endElement();
    $this->writer->endElement();
    $this->writer->endDocument();
    file_put_contents($this->directory . '/winesearcherfeed.xml', $this->writer->flush(true));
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