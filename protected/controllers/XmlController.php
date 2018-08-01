<?php
/**
 * Created by ostashev@shogo.ru (19.07.2018 14:56)
 */

class XmlController extends CController
{

  public function actionYandex()
  {
    /** @var \argilla\catalog\yml\YandexXmlProvider $provider */
    $provider = Yii::createComponent([
      'class' => \argilla\catalog\yml\YandexXmlProvider::class,
      'fileName' => __DIR__ . '/../../f/xml/yandex.xml',
      'force' => Yii::app()->request->getParam('force') === 'force',
      'builder' => function (\argilla\catalog\yml\YandexXmlProvider $provider) {
        $db = Yii::app()->db;

        //строим criteria
        $criteria = new CDbCriteria([
          'condition' => 'product.visible = 1 and product.dump = 1 and product.price > 0 '
            . ' and partition.is_export_yandex = 1 and category.is_export_yandex = 1 and collection.is_export_yandex',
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

        $assignmentRepository = new \argilla\catalog\yml\repository\ProductAssignmentReadRepository($db);
        $imageRepository = new \argilla\catalog\yml\repository\ProductImageReadRepository($db);
        $productRepository = new \argilla\catalog\yml\repository\ProductReadRepository($db, $assignmentRepository, $imageRepository);

        $xmlBuilder = new \argilla\catalog\yml\YandexXmlBuilder($criteria, $productRepository);
        $xmlBuilder->exec($provider->fileName);
      },
    ]);
    $provider->init();
    echo $provider->render();
  }

  public function actionSitemap()
  {

    Yii::import('frontend.components.url.*');

    /** @var FUrlManager $urlManager */
    $urlManager = Yii::createComponent([
      'class' => 'FUrlManager',
      'urlFormat' => 'path',
      'useStrictParsing' => true,
      'showScriptName' => false,
      'baseUrl' => 'http://oboima.ru/',
    ]);
    $urlManager->init();



    $sitemap = dirname(__DIR__) . '/../f/sitemap/sitemap.xml';
    $index = dirname(__DIR__) . '/../f/sitemap/sitemap-index.xml';

    if(!file_exists(pathinfo($sitemap, PATHINFO_DIRNAME)))
    {
      CFileHelper::createDirectory(pathinfo($sitemap, PATHINFO_DIRNAME), 0766, true);
    }

    $builder = new \argilla\sitemap\Builder($urlManager, $sitemap, $index);
    $builder->exec();



  }

  public function actionGoogle()
  {
    echo __METHOD__;
  }
}