<?php

namespace argilla\catalog\yml\builder;

use argilla\catalog\yml\models\YandexTurboItemOffer;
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
class YandexTurboBuilder extends YmlBuilder
{
  private $auth = ["Authorization: OAuth y0_AgAAAAAA3GKKAAUEegAAAAD0oeVBwzyaBSZXQaKwZ4zwafQVZk6ppnk"];
  // private $mode = 'DEBUG';
  private $chunkBy = 800;
  private $mode = 'PRODUCTION';
  public function build()
  {
    //offers
    $offers = [];

    foreach($this->repository->getOffers() as $item)
      $offers[] = new YandexTurboItemOffer($item, $this->urlManager);

    print "total ". count($offers)." offers\n";

    $ch = curl_init('https://api.webmaster.yandex.net/v4/user'); 
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE); 
    curl_setopt($ch, CURLOPT_POST, 0); 

    curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1; SV1; .NET CLR 1.1.4322)"); 
    curl_setopt($ch, CURLOPT_HEADER, 0); 
    curl_setopt($ch, CURLOPT_HTTPHEADER, $this->auth);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1); 

    $data = json_decode(curl_exec($ch), true);
    print_r($data);

    print 'try get upload';
    curl_setopt($ch, CURLOPT_URL, 'https://api.webmaster.yandex.net/v4/user/'.$data['user_id'].'/hosts/https:polov.ru:443/turbo/uploadAddress?mode='.$this->mode);
    $data = array_merge($data, json_decode(curl_exec($ch), true));

    print_r($data);
    if(!isset($data['upload_address'])) 
      die('no correct upload address from yandex');

    if(!isset($data['user_id'])) 
      die('no correct answer from yandex');

    $chunks = array_chunk($offers, $this->chunkBy);

    $i = 0;
    foreach ($chunks as $chunk) {
      $this->xml->startDocument('1.0', 'utf-8');
      $this->xml->startElement('rss');
      $this->xml->writeAttribute('xmlns:yandex', 'http://news.yandex.ru');
      $this->xml->writeAttribute('xmlns:media', 'http://search.yahoo.com/mrss/');
      $this->xml->writeAttribute('xmlns:turbo', 'http://turbo.yandex.ru');
      $this->xml->writeAttribute('version', '2.0');
      $this->xml->startElement('channel');
      
      $this
        ->buildTitle()
        ->buildLink()
        ->buildDescription();

      foreach($chunk as $offer)
        $this->offerBuilder->writeOffer($offer);
      
      $this->xml->endElement();
      $this->xml->endElement();
      
      $chunkData = $this->xml->outputMemory(true);

      $chunkData = str_replace('http://polov.ru', 'https://polov.ru', $chunkData); // debug host
      $chunkData = str_replace('<a href="/', '<a href="https://polov.ru/', $chunkData);
      $chunkData = str_replace('src="/', 'src="https://polov.ru/', $chunkData);

      curl_setopt($ch, CURLOPT_URL, $data['upload_address']); 
      curl_setopt($ch, CURLOPT_POST, 1); 
      curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge($this->auth, ["Content-Type: application/rss+xml"]));
      curl_setopt($ch, CURLOPT_POSTFIELDS, $chunkData);

      $result = json_decode(curl_exec($ch), true);

      // print "\n". date("H:i d/m/Y"). "\n" . $chunkData . "\n"; // debug

      print_r($result);
      // exit;

      sleep(5);
      $i++;
      // if($i >=2)  exit;
    }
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