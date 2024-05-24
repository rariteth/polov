<?php

namespace argilla\catalog\yml;


use argilla\catalog\yml\builder\GoogleItemBuilder;
use argilla\catalog\yml\builder\GoogleXmlBuilder;
use argilla\catalog\yml\builder\YandexTurboBuilder;
use argilla\catalog\yml\builder\YandexTurboItemBuilder;
use argilla\catalog\yml\builder\YadvertBuilder;
use argilla\catalog\yml\builder\YadvertOfferBuilder;
use argilla\catalog\yml\builder\YmlBuilder;
use argilla\catalog\yml\builder\YmlWebBuilder;
use argilla\catalog\yml\builder\YmlWebOfferBuilder;
use argilla\catalog\yml\builder\YmlCategoryBuilder;
use argilla\catalog\yml\builder\YmlDbsBuilder;
use argilla\catalog\yml\builder\YmlDbsOfferBuilder;
use argilla\catalog\yml\builder\YmlOfferBuilder;
use argilla\modules\gift\components\MarketPromo;
use argilla\modules\googleXml\components\XmlRepository;
use argilla\modules\yandexYml\components\YadvertRepository;
use argilla\modules\yandexYml\components\YmlDbsRepository;
use argilla\modules\yandexYml\components\YmlWebRepository;
use argilla\modules\yandexYml\components\YmlRepository;
use argilla\modules\yandexYml\components\YmlSearchRepository;
use CConsoleCommand;
use CUrlManager;
use FUrlManager;
use Yii;
use ProductDump;

use argilla\core\csv\CsvConfig;
use argilla\core\csv\CsvStreamIterator;

Yii::import('frontend.components.ar.*');
Yii::import('frontend.components.url.*');
Yii::import('frontend.components.redirect.*');
Yii::import('frontend.models.seo.*');

Yii::import('frontend.models.xml.*');
Yii::import('frontend.share.helpers.*');
Yii::import('frontend.share.behaviors.*');
Yii::import('frontend.share.components.*');
Yii::import('frontend.share.components.dao.*');
Yii::import('frontend.commands.components.*');
Yii::import('backend.modules.product.models.dump.ProductDump');
Yii::import('frontend.models.product.ProductAssignment');

class YmlCommand extends CConsoleCommand
{
  /**
   * @param null $baseUrl
   * @param $dealerId
   *
   * @throws \CException
   */
  public function actionIndex($baseUrl = null)
  {
    \Utils::longLife(30);

    $baseUrl = $baseUrl ?? env('APP_BASE_URL');
    
    /** @var YmlBuilder $builder */
    $builder = Yii::createComponent([
      'class' => YmlBuilder::class,
      'fileName' => 'yandex.xml',
      'shopOptions' => $this->getShopOptions(),
      'urlManager' => $this->getUrlManager($baseUrl),
    ]);

    $ymlRepository = new YmlRepository();

    $builder->setRepository($ymlRepository);
    
    $builder->offerBuilder = Yii::createComponent([
      'class' => YmlOfferBuilder::class,
      'xml' => $builder->xml,
      'urlManager' => $builder->urlManager,
    ]);
    
    $builder->categoryBuilder = Yii::createComponent([
      'class' => YmlCategoryBuilder::class,
      'xml' => $builder->xml,
    ]);

    $builder->promo = new MarketPromo();
    
    $builder->build();
  }
  
  public function actionYandexDbs($baseUrl = null)
  {
    \Utils::longLife(30);
    
    $baseUrl = $baseUrl ?? env('APP_BASE_URL');
    
    /** @var YmlBuilder $builder */
    $builder = Yii::createComponent([
      'class' => YmlDbsBuilder::class,
      'fileName' => 'yandex_dbs.xml',
      'shopOptions' => $this->getShopOptions(),
      'urlManager' => $this->getUrlManager($baseUrl),
    ]);
    
    $ymlRepository = new YmlDbsRepository();
    
    $builder->setRepository($ymlRepository);
    
    $builder->offerBuilder = Yii::createComponent([
      'class' => YmlDbsOfferBuilder::class,
      'xml' => $builder->xml,
      'urlManager' => $builder->urlManager,
    ]);
    
    $builder->categoryBuilder = Yii::createComponent([
      'class' => YmlCategoryBuilder::class,
      'xml' => $builder->xml,
    ]);
    
    $builder->build();
  }

  public function actionYandexWeb($baseUrl = null)
  {
    \Utils::longLife(30);
    
    $baseUrl = $baseUrl ?? env('APP_BASE_URL');
    
    /** @var YmlBuilder $builder */
    $builder = Yii::createComponent([
      'class' => YmlWebBuilder::class,
      'fileName' => 'yandex_web.xml',
      'shopOptions' => $this->getShopOptions(),
      'urlManager' => $this->getUrlManager($baseUrl),
    ]);
    
    $ymlRepository = new YmlWebRepository();
    
    $builder->setRepository($ymlRepository);
    
    $builder->offerBuilder = Yii::createComponent([
      'class' => YmlWebOfferBuilder::class,
      'xml' => $builder->xml,
      'urlManager' => $builder->urlManager,
    ]);
    
    $builder->categoryBuilder = Yii::createComponent([
      'class' => YmlCategoryBuilder::class,
      'xml' => $builder->xml,
    ]);
    
    $builder->build();
  }
  
  public function actionYadvert($baseUrl = null)
  {
    \Utils::longLife(30);
    
    $baseUrl = $baseUrl ?? env('APP_BASE_URL');
    
    /** @var YmlBuilder $builder */
    $builder = Yii::createComponent([
      'class' => YadvertBuilder::class,
      'fileName' => 'yandexAdvert.xml',
      'shopOptions' => $this->getShopOptions(),
      'urlManager' => $this->getUrlManager($baseUrl),
    ]);
    
    $ymlRepository = new YadvertRepository();
    
    $builder->setRepository($ymlRepository);
    
    $builder->offerBuilder = Yii::createComponent([
      'class' => YadvertOfferBuilder::class,
      'xml' => $builder->xml,
      'urlManager' => $builder->urlManager,
    ]);
    
    $builder->build();
  }
  
  public function actionSearch($baseUrl = null)
  {
    $baseUrl = $baseUrl ?? env('APP_BASE_URL');
    
    /** @var YmlBuilder $builder */
    $builder = Yii::createComponent([
      'class' => YmlBuilder::class,
      'fileName' => 'yandex_search.xml',
      'shopOptions' => $this->getShopOptions(),
      'urlManager' => $this->getUrlManager($baseUrl),
    ]);
    
    $builder->setRepository(new YmlSearchRepository());
    
    $builder->offerBuilder = Yii::createComponent([
      'class' => YmlOfferBuilder::class,
      'xml' => $builder->xml,
      'urlManager' => $builder->urlManager,
      'exclusionFiels' => ['description'],
    ]);
    
    $builder->categoryBuilder = Yii::createComponent([
      'class' => YmlCategoryBuilder::class,
      'xml' => $builder->xml,
    ]);
    
    $builder->build();
  }
  
  /**
   * @param null $baseUrl
   *
   * @throws \CException
   */
  public function actionGoogle($baseUrl = null)
  {
    $baseUrl = $baseUrl ?? env('APP_BASE_URL');
    
    /** @var YmlBuilder $builder */
    $builder = Yii::createComponent([
      'class' => GoogleXmlBuilder::class,
      'fileName' => 'google.xml',
      'shopOptions' => $this->getShopOptions(),
      'urlManager' => $this->getUrlManager($baseUrl),
    ]);
    
    $builder->setRepository(new XmlRepository());
    
    $builder->offerBuilder = Yii::createComponent([
      'class' => GoogleItemBuilder::class,
      'xml' => $builder->xml,
      'urlManager' => $builder->urlManager,
    ]);
    
    $builder->build();
  }
  
  private function getUrlManager(string $baseUrl): CUrlManager
  {
    /** @var FUrlManager $urlManager */
    $urlManager = Yii::createComponent([
      'class' => 'FUrlManager',
      'urlFormat' => 'path',
      'useStrictParsing' => true,
      'showScriptName' => false,
      'baseUrl' => $baseUrl,
    ]);
    $urlManager->init();
    
    return $urlManager;
  }
  
  private function getShopOptions()
  {
    $data = [
      'name' => 'ПоловЪ',
      'company' => 'ООО «АйТи Олимп»',
      'url' => 'https://polov.ru/',
      'platform' => 'Argilla'
    ];
    
    return $data;
  }

  public function actionYaTurboClear() 
  {
    print "clear turbo\n";
    $path = '../f/xml/polov.csv';
    $path_xml = '../f/xml/polov.xml';
    system('pwd');
    if( !file_exists($path) )
    {
      throw new \RuntimeException('Ошибка, отсутствует обязательная директория '.$path);
    }

    $resource = fopen($path_xml, 'w+');

    $csvConfig = new CsvConfig();
    $csvConfig->setDelimiter(',');
    $csvConfig->setFilePath($path);
    $csvConfig->setEnclosure('"');

    $xmlWriter = new \XMLWriter();

    $iterator = new CsvStreamIterator($csvConfig);
    
    $xmlWriter->openMemory();
    $xmlWriter->setIndent(2);
    $xmlWriter->startDocument('1.0', 'utf-8');
    $xmlWriter->startElement('rss');
    $xmlWriter->writeAttribute('xmlns:yandex', 'http://news.yandex.ru');
    $xmlWriter->writeAttribute('xmlns:media', 'http://search.yahoo.com/mrss/');
    $xmlWriter->writeAttribute('xmlns:turbo', 'http://turbo.yandex.ru');
    $xmlWriter->writeAttribute('version', '2.0');
    $xmlWriter->startElement('channel');

    $xmlWriter->writeElement('title', 'ПоловЪ');
    $xmlWriter->writeElement('link', 'https://polov.ru/');
    $xmlWriter->writeElement('description', 'ООО «АйТи Олимп»');

    foreach($iterator as $row)
    {
      if(isset($row[4]) and !empty($row[4]) and substr($row[4], 0, 4) == 'http')
      {
        $xmlWriter->startElement('item');
        $xmlWriter->writeAttribute('turbo', 'false');
        $xmlWriter->writeElement('link', $row[4]);
        $xmlWriter->endElement();
      }
    }

    $xmlWriter->endElement();
    $xmlWriter->endElement();
    $xmlWriter->endDocument();

    fwrite($resource, $xmlWriter->outputMemory(true));
    fclose($resource);
  }

  public function actionYaTurbo($baseUrl = null)
  {
    $baseUrl = $baseUrl ?? env('APP_BASE_URL');
    
    /** @var YmlBuilder $builder */
    $builder = Yii::createComponent([
      'class' => YandexTurboBuilder::class,
      'fileName' => 'ya-turbo.xml',
      'shopOptions' => $this->getShopOptions(),
      'urlManager' => $this->getUrlManager($baseUrl),
    ]);
    
    $builder->setRepository(new YmlWebRepository());
    
    $builder->offerBuilder = Yii::createComponent([
      'class' => YandexTurboItemBuilder::class,
      'xml' => $builder->xml,
      'urlManager' => $builder->urlManager,
    ]);
    
    $builder->build();
  }
  
}
