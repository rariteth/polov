<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.models.xml.*');
Yii::import('frontend.share.helpers.*');
Yii::import('frontend.share.behaviors.*');
Yii::import('frontend.share.components.*');
Yii::import('frontend.share.components.dao.*');
Yii::import('frontend.commands.components.*');

class XmlExportCommand extends LoggingCommand
{
  public function actionIndex()
  {
    try
    {
      $xml = new YandexXmlBuilder();
      $xml->alwaysForce = true;

      //$xml->debugLimit = 2;

      $xml->dataProvider = new YandexDataProvider(new CDbCriteria(), new CDbCriteria());
      $xml->build();
    }
    catch(CException $e)
    {
      $this->logger->error($e->getMessage());
    }
  }

  public function actionTest()
  {
    $i = 0;
    $repository = new \argilla\catalog\repository\ProductRepository(Yii::app()->db);
    foreach($repository->findProducts() as $product) {

      echo $product->id .PHP_EOL;
    }

    echo $i . PHP_EOL;
    echo sprintf('%0.5f',Yii::getLogger()->getExecutionTime()) .' c.' . PHP_EOL;
    echo round(memory_get_peak_usage()/(1024*1024),2)."MB";
  }
}