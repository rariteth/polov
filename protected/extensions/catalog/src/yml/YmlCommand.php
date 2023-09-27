<?php

namespace argilla\catalog\yml;


use argilla\catalog\yml\builder\GoogleItemBuilder;
use argilla\catalog\yml\builder\GoogleXmlBuilder;
use argilla\catalog\yml\builder\YadvertBuilder;
use argilla\catalog\yml\builder\YadvertOfferBuilder;
use argilla\catalog\yml\builder\YmlBuilder;
use argilla\catalog\yml\builder\YmlCategoryBuilder;
use argilla\catalog\yml\builder\YmlDbsBuilder;
use argilla\catalog\yml\builder\YmlDbsOfferBuilder;
use argilla\catalog\yml\builder\YmlOfferBuilder;
use argilla\modules\gift\components\MarketPromo;
use argilla\modules\googleXml\components\XmlRepository;
use argilla\modules\yandexYml\components\YadvertRepository;
use argilla\modules\yandexYml\components\YmlDbsRepository;
use argilla\modules\yandexYml\components\YmlRepository;
use argilla\modules\yandexYml\components\YmlSearchRepository;
use CConsoleCommand;
use CUrlManager;
use FUrlManager;
use Yii;
use ProductDump;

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
  
}
