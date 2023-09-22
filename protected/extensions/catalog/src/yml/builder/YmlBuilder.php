<?php


namespace argilla\catalog\yml\builder;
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
class YmlBuilder extends \CComponent
{
  public $fileName;

  /** @var array Массив элементов которые могут быть использованы внутри тега shop*/
  public $shopOptions = [];

  /** @var MarketPromo */
  public $promo;

  /** @var XMLWriter */
  protected $_xml;
  /**
   * @var string Полный путь к файлу в который будет записана итоговая xml.
   * Если не задано явно, будет создан файл по умолчанию f/xml/{$this->fileName}.xml
   */
  protected $_filePath;

  /**
   * @var string Полный путь к временному файлу в который будут записаны элементы <offers />.
   * Если не задано явно, будет создан файл по умолчанию f/xml/{$this->fileName}.offers.xml
   */
  protected $_tmpOffersFilePath;

  /**
   * @var string Полный путь к временному файлу в который будут записаны элементы <categories />.
   * Если не задано явно, будет создан файл по умолчанию f/xml/{$this->fileName}.categories.xml
   */
  protected $_tmpCategoriesFilePath;

  protected $_tmpPromosFilePath;

  /** @var CUrlManager TODO: ref */
  public $urlManager;

  /** @var YmlOfferBuilder  TODO: ref */
  public $offerBuilder;

  /** @var YmlCategoryBuilder TODO: ref */
  public $categoryBuilder;

  /** @var  */
  protected $_repository = [
    'class' => YmlRepository::class,
  ];

  public function build()
  {
    //offers
    $resource = fopen($this->tmpOffersFilePath, 'w');

    $this->xml->startElement('offers');

    $categories = [];
    $productIdList = [];
    foreach ($this->repository->getOffers() as $offer) {
      $ymlOffer = new YmlOffer($offer, $this->urlManager);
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
      ->buildPlatform()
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

  public function buildPromos($productIdList = [])
  {
    if( file_exists($this->tmpPromosFilePath) )
      unlink($this->tmpPromosFilePath);

    if( !$this->promo )
      return;

    $this->promo->setAllowedProductIdList($productIdList);

    if( !($promos = $this->promo->getPromos()))
      return;

    /** @var PromoGift[] $gifts */
    $gifts = [];
    foreach($promos as $promo)
    {
      $gifts = array_merge($gifts, $promo->getGiftList());
    }

    if( !$gifts )
      return;

    $resource = fopen($this->tmpPromosFilePath, 'w');
    $this->xml->startElement('gifts');
    foreach($gifts as $gift)
    {
      $this->xml->startElement('gift');
      $this->xml->writeAttribute('id', $gift->getId());
      $this->xml->writeElement('name', $gift->getName());
      if( $picture = $gift->getPicture() )
        $this->xml->writeElement('picture', $this->urlManager->createUrl($gift->getPicture()));
      $this->xml->endElement();
    }
    $this->xml->endElement();

    $this->xml->startElement('promos');
    foreach($promos as $promo)
    {
      $this->xml->startElement('promo');
      $this->xml->writeAttribute('id', $promo->getId());
      $this->xml->writeAttribute('type', $promo->getType());
      if( $description = $promo->getDescription() )
        $this->xml->writeElement('description', $description);
      if( $url = $promo->getUrl() )
        $this->xml->writeElement('url', $this->urlManager->createUrl($url));
      $this->xml->startElement('purchase');
      foreach($promo->getPurchaseList() as $purchase)
      {
        $this->xml->startElement('product');
        $this->xml->writeAttribute('offer-id', $purchase->getId());
        $this->xml->endElement();
      }
      $this->xml->endElement();
      $this->xml->startElement('promo-gifts');
      foreach($promo->getGiftList() as $gift)
      {
        $this->xml->startElement('promo-gift');
        $this->xml->writeAttribute('gift-id', $gift->getId());
        $this->xml->endElement();
      }
      $this->xml->endElement();
      $this->xml->endElement();
    }

    $this->xml->endElement();

    fwrite($resource, $this->xml->outputMemory(true));
    fclose($resource);
  }

  protected function collectCategories(YmlOffer $ymlOffer, &$categories)
  {
    if( !isset($categories[$ymlOffer->getPartitionId()]) ) {
      $categories[$ymlOffer->getPartitionId()] = [
        'id' => $ymlOffer->getPartitionId(),
        'name' => $ymlOffer->product->partition->name,
        'parent' => null
      ];
    }

    if( !isset($categories[$ymlOffer->getSectionId()]) ) {
      $categories[$ymlOffer->getSectionId()] = [
        'id' => $ymlOffer->getSectionId(),
        'parent' => $ymlOffer->getPartitionId(),
        'name' => $ymlOffer->product->section->name,
      ];
    }

    if( !isset($categories[$ymlOffer->getCategoryId()]) ) {
      $categories[$ymlOffer->getCategoryId()] = [
        'id' => $ymlOffer->getCategoryId(),
        'parent' => $ymlOffer->getSectionId(),
        'name' => $ymlOffer->product->type->name,
      ];
    }

  }

  protected function buildName()
  {
    if (!empty($this->shopOptions['name'])) {
      $this->xml->writeElement('name', $this->shopOptions['name']);
    }
    return $this;
  }
  
  protected function buildCompany()
  {
    if (!empty($this->shopOptions['company'])) {
      $this->xml->writeElement('company', $this->shopOptions['company']);
    }
    return $this;
  }
  
  protected function buildUrl()
  {
    if (($url = $this->shopOptions['url'] ?? $this->urlManager->baseUrl)) {
      $this->xml->writeElement('url', $url);
    }
    return $this;
  }
  
  protected function buildPlatform()
  {
    if (($platform = $this->shopOptions['platform'] )) {
      $this->xml->writeElement('platform', $platform);
    }
    return $this;
  }
  
  protected function buildDeliveryOptions()
  {
    if (!empty($this->shopOptions['delivery-options']) && is_array($this->shopOptions['delivery-options'])) {
      $this->xml->startElement('delivery-options');
      foreach ($this->shopOptions['delivery-options'] as $option) {
        $this->xml->startElement('option');
        foreach ($option as $attr => $val) {
          $this->xml->writeAttribute($attr, $val);
        }
        $this->xml->endElement();
      }
      $this->xml->endElement();
    }
    return $this;
  }
  
  protected function buildCurrencies()
  {
    $this->xml->startElement('currencies');
      $this->xml->startElement('currency');
      $this->xml->writeAttribute('id', 'RUR');
      $this->xml->writeAttribute('rate', '1');
      $this->xml->endElement();
    $this->xml->endElement();
    return $this;
  }

  public function setXml(XMLWriter $writer)
  {
    $this->_xml = $writer;
    return $this;
  }

  public function getXml()
  {
    if (!$this->_xml) {
      $this->_xml = new XMLWriter();
      $this->_xml->openMemory();
      $this->_xml->setIndent(true);
    }
    return $this->_xml;
  }

  public function setFilePath(string $path)
  {
    if (!is_writable($path))
      throw new DomainException("Файл: $path не доступен для записи");
    $this->_filePath = $path;
    return $this;
  }

  public function getFilePath()
  {
    if ($this->_filePath === null) {
      $filePath = \GlobalConfig::instance()->rootPath . '/f/xml/' . $this->fileName;

      if( !file_exists(pathinfo($filePath, PATHINFO_DIRNAME)) )
        CFileHelper::createDirectory(pathinfo($filePath, PATHINFO_DIRNAME), 0775, true);

      $this->_filePath = file_exists($filePath) ? realpath($filePath) : $filePath;
    }
    return $this->_filePath;
  }

  public function setTmpOffersFilePath(string $path)
  {
    if (!is_writable($path))
      throw new DomainException("Файл: $path не доступен для записи");
    $this->_tmpOffersFilePath = $path;
    return $this;
  }

  public function getTmpOffersFilePath()
  {
    if ($this->_tmpOffersFilePath === null) {
      $this->_tmpOffersFilePath = sprintf('%s/%s.offers.%s',
        pathinfo($this->filePath, PATHINFO_DIRNAME),
        pathinfo($this->filePath, PATHINFO_FILENAME),
        pathinfo($this->filePath, PATHINFO_EXTENSION)
      );
    }
    return $this->_tmpOffersFilePath;
  }

  public function setTmpCategoriesFilePath(string $path)
  {
    if (!is_writable($path))
      throw new DomainException("Файл: $path не доступен для записи");
    $this->_tmpCategoriesFilePath = $path;
    return $this;
  }

  public function getTmpCategoriesFilePath()
  {
    if ($this->_tmpCategoriesFilePath === null) {
      $this->_tmpCategoriesFilePath = sprintf('%s/%s.categories.%s',
        pathinfo($this->filePath, PATHINFO_DIRNAME),
        pathinfo($this->filePath, PATHINFO_FILENAME),
        pathinfo($this->filePath, PATHINFO_EXTENSION)
      );
    }
    return $this->_tmpCategoriesFilePath;
  }

  public function getTmpPromosFilePath()
  {
    if ($this->_tmpPromosFilePath === null) {
      $this->_tmpPromosFilePath = sprintf('%s/%s.promos.%s',
        pathinfo($this->filePath, PATHINFO_DIRNAME),
        pathinfo($this->filePath, PATHINFO_FILENAME),
        pathinfo($this->filePath, PATHINFO_EXTENSION)
      );
    }
    return $this->_tmpPromosFilePath;
  }




  public function setRepository($repository)
  {
    $this->_repository = $repository;
    return $this;
  }

  public function getRepository()
  {
    if (\is_string($this->_repository)) {
      $this->_repository = ['class' => $this->_repository];
    }

    if (\is_array($this->_repository)) {
      $this->_repository = Yii::createComponent($this->_repository);
    }

    if ($this->_repository instanceof YmlRepositoryOffersInterface) {
      return $this->_repository;
    }

    throw new DomainException('Конфигурация $this->repository не реализует ' . YmlRepositoryOffersInterface::class);
  }


}