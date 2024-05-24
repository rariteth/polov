<?php


namespace argilla\catalog\yml\builder;
use argilla\catalog\yml\models\YmlDbsOffer;
use argilla\catalog\yml\models\YmlWebOffer;
use argilla\catalog\yml\models\YadverOffer;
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
 * @property string $filePath
 * @property XMLWriter $xml
 * @property string $tmpOffersFilePath
 * @property string $tmpCategoriesFilePath
 * @property string $tmpPromosFilePath
 * @property YmlRepositoryOffersInterface $repository
 * @property YmlOfferBuilder $offerBuilder
 */
class YmlWebBuilder extends YmlBuilder
{
  public function build()
  {

    //собираем xml. Сначала во временный файл, потом переименовываем
    $tempFile = $this->filePath . '_' . date('Y-m-d H:i:s');

    $resource = fopen($tempFile, 'w');

    $this->xml->startDocument('1.0', 'UTF-8');
    $this->xml->text('<!DOCTYPE yml_catalog SYSTEM "shops.dtd">'.PHP_EOL);
    $this->xml->startElement('yml_catalog');
    $this->xml->writeAttribute('date', date('Y-m-d H:i'));
    $this->xml->startElement('shop');

    $this
      ->buildName()
      ->buildCompany()
      ->buildUrl()
      ->buildPlatform()
      ->buildDeliveryOptions()
      ->buildCurrencies();

    fwrite($resource, $this->xml->outputMemory(true));

    $categories = $offers = [];
    foreach ($this->repository->getOffers() as $offer) {
      $ymlOffer = new YmlWebOffer($offer, $this->urlManager);
      $this->collectCategories($ymlOffer, $categories);
      $offers[] = $ymlOffer;
    }

    //categories
    $this->xml->startElement('categories');

    foreach($categories as $category) {
      $this->categoryBuilder->writeCategory($category['id'], $category['name'], $category['parent']);
    }
    $this->xml->endElement();
    fwrite($resource, $this->xml->outputMemory(true));

    //offers
    $this->xml->startElement('offers');
    foreach($offers as $offer) {
      $this->offerBuilder->writeOffer($offer);
    }

    $this->xml->endElement();
    // fwrite($resource, $this->xml->outputMemory(true));

    // $this->xml->startElement('categories');
    // foreach($categories as $category) {
    //   $this->categoryBuilder->writeCategory($category['id'], $category['name'], $category['parent']);
    // }
    // $this->xml->endElement();

    $this->xml->endElement();
    $this->xml->endElement();

    fwrite($resource, $this->xml->outputMemory(true));
    fclose($resource);
    rename($tempFile, $this->filePath);
  }
}