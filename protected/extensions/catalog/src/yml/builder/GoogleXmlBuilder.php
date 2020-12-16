<?php


namespace argilla\catalog\yml\builder;

use argilla\catalog\yml\models\GoogleItem;
use argilla\catalog\yml\models\YmlOffer;
use argilla\catalog\yml\repository\YmlRepository;
use argilla\catalog\yml\repository\YmlRepositoryOffersInterface;
use CFileHelper;
use CUrlManager;
use DomainException;
use XMLWriter;
use Yii;

/**
 * Class YmlBuilder
 * @package argilla\catalog\yml\builder
 * @property string $filePath
 * @property XMLWriter $xml
 * @property string $tmpOffersFilePath
 * @property string $tmpCategoriesFilePath
 * @property YmlRepositoryOffersInterface $repository
 * @property YmlOfferBuilder $offerBuilder
 */
class GoogleXmlBuilder extends YmlBuilder
{
  public function build()
  {
    $categories = [];
    
    //offers
    $resource = fopen($this->tmpOffersFilePath, 'w');
    
    foreach($this->repository->getOffers() as $item)
    {
      $xmlItem = new GoogleItem($item, $this->urlManager);
      if( !isset($categories[$xmlItem->categoryId]) )
      {
        $categories[$xmlItem->categoryId] = [
          'id' => $xmlItem->categoryId,
          'name' => $xmlItem->product->type->name,
        ];
      }
      $this->offerBuilder->writeOffer($xmlItem);
    }
    
    fwrite($resource, $this->xml->outputMemory(true));
    fclose($resource);
    
    //собираем xml. Сначала во временный файл, потом переименовываем
    $tempFile = $this->filePath.'_'.date('Y-m-d H:i:s');
    $resource = fopen($tempFile, 'w');
    
    $this->xml->startDocument('1.0', 'utf-8');
    $this->xml->startElement('rss');
    $this->xml->writeAttribute('xmlns:g', 'http://base.google.com/ns/1.0');
    $this->xml->writeAttribute('version', '2.0');
    $this->xml->startElement('channel');
    
    $this
      ->buildTitle()
      ->buildLink()
      ->buildDescription();
    
    fwrite($resource, $this->xml->outputMemory(true));
    stream_copy_to_stream(fopen($this->tmpOffersFilePath, 'r'), $resource);
    
    $this->xml->endElement();
    $this->xml->endElement();
    
    fwrite($resource, $this->xml->outputMemory(true));
    fclose($resource);
    rename($tempFile, $this->filePath);
  }
  
  private function buildTitle()
  {
    if (!empty($this->shopOptions['name'])) {
      $this->xml->writeElement('title', $this->shopOptions['name']);
    }
    return $this;
  }
  
  private function buildLink()
  {
    if (($url = $this->shopOptions['url'] ?? $this->urlManager->baseUrl)) {
      $this->xml->writeElement('link', $url);
    }
    return $this;
  }
  
  private function buildDescription()
  {
    if (!empty($this->shopOptions['company'])) {
      $this->xml->writeElement('description', $this->shopOptions['company']);
    }
    return $this;
  }
}