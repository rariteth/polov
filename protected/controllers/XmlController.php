<?php
/**
 * Created by ostashev@shogo.ru (19.07.2018 14:56)
 */

class XmlController extends CController
{

  public function actionYandex()
  {



    $db = Yii::app()->db;
    $assignmentRepository = new \argilla\catalog\yml\repository\ProductAssignmentReadRepository($db);
    $productRepository = new \argilla\catalog\yml\repository\ProductReadRepository($db, $assignmentRepository);

    $criteria = new CDbCriteria([
      'condition' => 'product.visible = 1 and product.dump = 1 and collection.id = 10'
    ]);

    $xmlBuilder = new \argilla\catalog\yml\YandexXmlBuilder($criteria, $productRepository);


    header('Content-Type: application/xml; charset=utf-8');


    $file = __DIR__ . '/../../f/xml/yandex.xml';

    $xmlBuilder->exec($file);
    readfile($file);






  }

  public function actionGoogle()
  {
    echo __METHOD__;
  }
}