<?php


namespace argilla\catalog\yml\builder;
use argilla\catalog\yml\models\YmlDbsOffer;
use argilla\catalog\yml\models\YmlOffer;
use argilla\catalog\yml\repository\YmlRepository;
use argilla\catalog\yml\repository\YmlRepositoryOffersInterface;
use argilla\modules\gift\components\MarketPromo;
use argilla\modules\gift\entity\PromoGift;
use argilla\modules\yandexYml\components\Promo;
use CFileHelper;
use CUrlManager;
use DomainException;
use XMLWriter;
use Yii;

/**
 * Class YmlBuilder
 * @package argilla\catalog\yml\builder
 *
 * @property string $filePath
 * @property XMLWriter $xml
 * @property string $tmpOffersFilePath
 * @property string $tmpCategoriesFilePath
 * @property string $tmpPromosFilePath
 * @property YmlRepositoryOffersInterface $repository
 * @property YmlOfferBuilder $offerBuilder
 */
class YmlDbsBuilder extends YmlBuilder
{
  public function build()
  {
    //offers
    $resource = fopen($this->tmpOffersFilePath, 'w');

    $this->xml->startElement('offers');

    $categories = [];
    $productIdList = [];
    foreach ($this->repository->getOffers() as $offer) {
      $ymlOffer = new YmlDbsOffer($offer, $this->urlManager);
      $this->collectCategories($ymlOffer, $categories);
      $this->offerBuilder->writeOffer($ymlOffer);
      $productIdList[$ymlOffer->getId()] = $ymlOffer->getRealProductId();
    }

    $this->xml->endElement();
    fwrite($resource, $this->xml->outputMemory(true));
    fclose($resource);

    //categories
    $resource = fopen($this->tmpCategoriesFilePath, 'w');
    $this->xml->startElement('categories');
    foreach($categories as $category) {
      $this->categoryBuilder->writeCategory($category['id'], $category['name'], $category['parent']);
    }
    $this->xml->endElement();
    fwrite($resource, $this->xml->outputMemory(true));
    fclose($resource);

    $this->buildPromos($productIdList);

    //собираем xml. Сначала во временный файл, потом переименовываем
    $tempFile = $this->filePath . '_' . date('Y-m-d H:i:s');

    $resource = fopen($tempFile, 'w');

    $this->xml->startDocument('1.0', 'utf-8');
    $this->xml->text('<!DOCTYPE yml_catalog SYSTEM "shops.dtd">'.PHP_EOL);
    $this->xml->startElement('yml_catalog');
    $this->xml->writeAttribute('date', date('Y-m-d H:i'));
    $this->xml->startElement('shop');

    $this
      ->buildName()
      ->buildCompany()
      ->buildUrl()
      ->buildDeliveryOptions()
      ->buildCurrencies();

    fwrite($resource, $this->xml->outputMemory(true));
    stream_copy_to_stream(fopen($this->tmpCategoriesFilePath, 'r'), $resource);
    stream_copy_to_stream(fopen($this->tmpOffersFilePath, 'r'), $resource);

    if( file_exists($this->tmpPromosFilePath) )
    stream_copy_to_stream(fopen($this->tmpPromosFilePath, 'r'), $resource);

    $this->xml->endElement();
    $this->xml->endElement();

    fwrite($resource, $this->xml->outputMemory(true));
    fclose($resource);
    rename($tempFile, $this->filePath);
  }
  
}