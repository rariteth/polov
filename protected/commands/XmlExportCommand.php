<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.commands.components.*');
Yii::import('frontend.share.helpers.*');
Yii::import('frontend.share.behaviors.*');
Yii::import('frontend.share.components.*');

Yii::import('frontend.models.xml.*');
Yii::import('frontend.share.behaviors.dao.*');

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
}