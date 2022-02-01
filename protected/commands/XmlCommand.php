<?php
/**
 * Created by PhpStorm.
 * User: ostashev
 * Date: 26.07.18
 * Time: 16:37
 */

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


class XmlCommand extends CConsoleCommand
{

  /**
   * @throws CException
   */
  public function actionSitemap()
  {
    $_SERVER['HTTPS'] = 1; // Включаем схему https

    $sitemap = dirname(__DIR__) . '/../f/sitemap/sitemap.xml';
    $index = dirname(__DIR__) . '/../f/sitemap/sitemap-index.xml';

    if(!file_exists(pathinfo($sitemap, PATHINFO_DIRNAME)))
      CFileHelper::createDirectory(pathinfo($sitemap, PATHINFO_DIRNAME), 0775, true);

    /** @var \argilla\sitemap\SitemapProvider $provider */
    $provider = Yii::createComponent([
      'class' => \argilla\sitemap\SitemapProvider::class,
      'fileName' => $index,
      'force' => true,
      'builder' => function(\argilla\sitemap\SitemapProvider $provider) use ($sitemap, $index) {

        $urlManager = $this->getUrlManager();

        $dataProvider = new \argilla\sitemap\DataProvider($urlManager);

        $builder = new \argilla\sitemap\Builder($dataProvider, rtrim($urlManager->baseUrl, '/') . '/f/sitemap/', $sitemap, $index);
        $builder->exec();
      }
    ]);

    $provider->init();
  }

  /**
   * @throws CException
   */
  public function actionYandex()
  {
    $xmlPath = __DIR__ . '/../../f/xml/yandex.xml';
    if(!file_exists(pathinfo($xmlPath, PATHINFO_DIRNAME)))
      CFileHelper::createDirectory(pathinfo($xmlPath, PATHINFO_DIRNAME), 0775, true);

    /** @var \argilla\catalog\yml\YandexXmlProvider $provider */
    $provider = Yii::createComponent([
      'class' => \argilla\catalog\yml\YandexXmlProvider::class,
      'fileName' => $xmlPath,
      'force' => true,
      'builder' => function (\argilla\catalog\yml\YandexXmlProvider $provider) {
        $db = Yii::app()->db;

        //строим criteria
        $criteria = new CDbCriteria([
          'condition' => 'product.visible = 1 and product.price > 0'
        ]);

        $hasImg = $db->createCommand()
          ->select('img.parent')
          ->from('{{product_img}} as img')
          ->where('img.type = :type', [':type' => 'main'])
          ->queryColumn();

        $withoutImages = $db->createCommand()
          ->select('product.id')
          ->from('{{product}} as product')
          ->where(['NOT IN', 'product.id', $hasImg])
          ->queryColumn();

        $criteria->addNotInCondition('product.id', $withoutImages);

        $productRepository = $this->getProductRepository($db);

        $xmlBuilder = new \argilla\catalog\yml\YandexXmlBuilder($criteria, $productRepository, $this->getUrlManager());
        $xmlBuilder->exec($provider->fileName);
      },
    ]);
    $provider->init();
  }
  
  /**
   * @throws CException
   */
  public function actionYandexDbs()
  {
    $xmlPath = __DIR__ . '/../../f/xml/yandex_dbsn.xml';
    if(!file_exists(pathinfo($xmlPath, PATHINFO_DIRNAME)))
      CFileHelper::createDirectory(pathinfo($xmlPath, PATHINFO_DIRNAME), 0775, true);
    
    /** @var \argilla\catalog\yml\YandexXmlProvider $provider */
    $provider = Yii::createComponent([
      'class' => \argilla\catalog\yml\YandexXmlProvider::class,
      'fileName' => $xmlPath,
      'force' => true,
      'builder' => function (\argilla\catalog\yml\YandexXmlProvider $provider) {
        $db = Yii::app()->db;
        
        //строим criteria
        $criteria = new CDbCriteria([
          'condition' => "product.visible = 1 and product.price > 0 AND product.weight != 0 AND product.dimensions != '' ",
        ]);
        
        $hasImg = $db->createCommand()
          ->select('img.parent')
          ->from('{{product_img}} as img')
          ->where('img.type = :type', [':type' => 'main'])
          ->queryColumn();
        
        $withoutImages = $db->createCommand()
          ->select('product.id')
          ->from('{{product}} as product')
          ->where(['NOT IN', 'product.id', $hasImg])
          ->queryColumn();
        
        $criteria->addNotInCondition('product.id', $withoutImages);
        
        $productRepository = $this->getProductRepository($db);
        $productRepository->getSetParamIds([74, 66, 68, 98, 69, 79, 65]);
        
        $xmlBuilder = new \argilla\catalog\yml\YandexDbsXmlBuilder($criteria, $productRepository, $this->getUrlManager());
        $xmlBuilder->exec($provider->fileName);
      },
    ]);
    $provider->init();
  }
  
  
  public function actionYandexSnippet()
  {
    $xmlPath = __DIR__ . '/../../f/xml/yandex-snippet.xml';
    if(!file_exists(pathinfo($xmlPath, PATHINFO_DIRNAME)))
      CFileHelper::createDirectory(pathinfo($xmlPath, PATHINFO_DIRNAME), 0775, true);

    /** @var \argilla\catalog\yml\YandexXmlProvider $provider */
    $provider = Yii::createComponent([
      'class' => \argilla\catalog\yml\YandexXmlProvider::class,
      'fileName' => $xmlPath,
      'force' => true,
      'builder' => function (\argilla\catalog\yml\YandexXmlProvider $provider) {
        $db = Yii::app()->db;

        //строим criteria
        $criteria = new CDbCriteria([
          'condition' => 'product.visible = 1 and partition.id is not null and collection.id is not null',
        ]);

        $productRepository = $this->getProductRepository($db);

        $xmlBuilder = new \argilla\catalog\yml\YandexXmlBuilder($criteria, $productRepository, $this->getUrlManager());
        $xmlBuilder->exec($provider->fileName);
      },
    ]);
    $provider->init();
  }

  private function getProductRepository(CDbConnection $db): \argilla\catalog\yml\repository\ProductReadRepository
  {
    $assignmentRepository = new \argilla\catalog\yml\repository\ProductAssignmentReadRepository($db);
    $imageRepository = new \argilla\catalog\yml\repository\ProductImageReadRepository($db);
    $paramReadRepository = new \argilla\catalog\yml\repository\ProductParamReadRepository($db);
    $recommendRepository = new \argilla\catalog\yml\repository\ProductRecommendReadRepository($db);
    $productRepository = new \argilla\catalog\yml\repository\ProductReadRepository($db, $assignmentRepository, $imageRepository, $recommendRepository, $paramReadRepository);
   
    return $productRepository;
  }

  private function getUrlManager()
  {
    /** @var FUrlManager $urlManager */
    $urlManager = Yii::createComponent([
      'class' => 'FUrlManager',
      'urlFormat' => 'path',
      'useStrictParsing' => true,
      'showScriptName' => false,
      'baseUrl' => env('APP_BASE_URL'),
    ]);
    $urlManager->init();
    return $urlManager;
  }
}