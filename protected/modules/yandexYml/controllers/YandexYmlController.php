<?php

namespace argilla\modules\yandexYml\controllers;

use CDbConnection;
use CDbCriteria;
use FUrlManager;
use Yii, FController, Utils;
use CException, CConsoleCommandRunner;

Yii::import('frontend.share.components.SqlIterator');

class YandexYmlController extends FController
{
  protected function beforeAction($action)
  {
    Utils::yiiLogDisabled();

    return parent::beforeAction($action);
  }
  
  public function actionYml()
  {
    $fileName = Yii::getPathOfAlias('frontend')."/../f/xml/yandex.xml";

    if( Yii::app()->request->getParam('force') === 'force' )
      $this->buildXml('index');
    
    header('Content-Type: application/xml; charset=utf-8');
    header('Content-Length: '.filesize(realpath($fileName)));
    readfile($fileName);
  }

  public function actionWebYml()
  {
    $fileName = Yii::getPathOfAlias('frontend')."/../f/xml/yandex_web.xml";

    if( Yii::app()->request->getParam('force') === 'force' )
      $this->buildXml('yandexWeb');
    
    ob_end_clean();
    
    header('Content-Type: application/xml; charset=utf-8');
    /*header('Content-Length: '.filesize(realpath($fileName)));
    readfile($fileName);*/
    echo file_get_contents("https://".$_SERVER['HTTP_HOST']."/f/xml/yandex_web.xml");
  }
  
  public function actionYadvert()
  {
    $fileName = Yii::getPathOfAlias('frontend')."/../f/xml/yandexAdvert.xml";
    
    header('Content-Type: application/xml; charset=utf-8');
    header('Content-Length: '.filesize(realpath($fileName)));
    readfile($fileName);
  }
  
  public function actionSearchYml()
  {
/*    if( Yii::app()->request->getParam('force') === 'force' )
      $this->buildXml('search');
    
    $fileName = Yii::getPathOfAlias('frontend')."/../f/xml/yandex_search.xml";
    header('Content-Type: application/xml; charset=utf-8');
    header('Content-Length: '.filesize($fileName));
    readfile($fileName);*/
  }
  
  private function buildXml($action)
  {
    if( !$action)
      $action = 'index';
    $runner = new CConsoleCommandRunner();

    $runner->commands = [
      'yml' => [
        'class' => \argilla\catalog\yml\YmlCommand::class,
      ],
    ];
    $runner->run([
      'yiic',
      'yml',
      $action,
      '--baseUrl='.Yii::app()->request->hostInfo,
    ]);
  }

  private function getProductRepository(CDbConnection $db): \argilla\catalog\yml\repository\ProductReadRepository
  {
    $assignmentRepository = new \argilla\catalog\yml\repository\ProductAssignmentReadRepository($db);
    $imageRepository = new \argilla\catalog\yml\repository\ProductImageReadRepository($db);
    $recommendRepository = new \argilla\catalog\yml\repository\ProductRecommendReadRepository($db);
    $productRepository = new \argilla\catalog\yml\repository\ProductReadRepository($db, $assignmentRepository, $imageRepository, $recommendRepository);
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
      'baseUrl' => env('APP_BASE_URL', 'https://mnogotelefonov.ru/'),
    ]);
    $urlManager->init();
    return $urlManager;
  }
}