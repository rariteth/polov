<?php
/**
 * Created by ostashev@shogo.ru (19.07.2018 14:56)
 */

class XmlController extends CController
{

  /**
   * @throws CException
   */
  public function actionYandex()
  {


    echo 123;

    die();
  }

  /**
   * @throws CException
   */
  public function actionSitemap()
  {

    Yii::import('frontend.components.url.*');


    $sitemap = dirname(__DIR__) . '/../f/sitemap/sitemap.xml';
    $index = dirname(__DIR__) . '/../f/sitemap/sitemap-index.xml';

    if(!file_exists(pathinfo($sitemap, PATHINFO_DIRNAME)))
      CFileHelper::createDirectory(pathinfo($sitemap, PATHINFO_DIRNAME), 0775, true);

    /** @var \argilla\sitemap\SitemapProvider $provider */
    $provider = Yii::createComponent([
      'class' => \argilla\sitemap\SitemapProvider::class,
      'fileName' => $index,
      'force' => Yii::app()->request->getParam('force') === 'force',
      'builder' => function(\argilla\sitemap\SitemapProvider $provider) use ($sitemap, $index) {

        /** @var FUrlManager $urlManager */
        $urlManager = Yii::createComponent([
          'class' => 'FUrlManager',
          'urlFormat' => 'path',
          'useStrictParsing' => true,
          'showScriptName' => false,
          'baseUrl' => 'http://oboima.ru',
        ]);
        $urlManager->init();

        $dataProvider = new \argilla\sitemap\DataProvider($urlManager);

        $builder = new \argilla\sitemap\Builder($dataProvider, rtrim($urlManager->baseUrl, '/') . '/f/sitemap/', $sitemap, $index);
        $builder->exec();
      }
    ]);

    $provider->init();
    $provider->render();
  }

  public function actionGoogle()
  {
    echo __METHOD__;
  }
}