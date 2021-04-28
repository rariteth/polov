<?php


namespace argilla\catalog\yml\builder;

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
class YadvertBuilder extends YmlBuilder
{
  public $seller;
  
  public function __construct()
  {
    $this->seller = $this->setSeller();
  }
  
  public function build()
  {
    //собираем xml. Сначала во временный файл, потом переименовываем
    $tempFile = $this->filePath.'_'.date('Y-m-d H:i:s');
    $resource = fopen($tempFile, 'w');
    
    $this->xml->startDocument('1.0', 'utf-8');
    $this->xml->startElement('feed');
    $this->xml->writeAttribute('version', '1');
  
    $this->xml->startElement('offers');
    foreach($this->repository->getOffers() as $offer)
    {
      $ymlOffer = new YadverOffer($offer, $this->urlManager);
      $ymlOffer->setSeller($this->seller);
    
      $this->offerBuilder->writeOffer($ymlOffer);
    }
    $this->xml->endElement();
    $this->xml->endElement();
    
    fwrite($resource, $this->xml->outputMemory(true));
    fclose($resource);
    
    rename($tempFile, $this->filePath);
  }
  
  private function setSeller()
  {
    $seller = [
      'contacts' => [
        'phone' => '8-800-444-65-62',
        'contact-method' => 'only-phone',
      ],
      'locations' => [
        ['address' => 'Россия, Москва, Дорогобужская улица, дом 14, корпус 1, подъезд 7'],
        ['address' => 'Россия, Одинцово, Маковского улица, дом 20']
      ],
    ];
    
    return $seller;
  }
  
}