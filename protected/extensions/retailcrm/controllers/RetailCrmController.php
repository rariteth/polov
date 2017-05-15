<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
//Yii::import('ext.retailcrm.components.*');
//Yii::import('ext.retailcrm.components.xml.*');
//Yii::import('ext.retailcrm.components.product.*');
use argilla\ext\retailCrm\components\RetailCrmXmlBuilder;
use argilla\ext\retailCrm\components\RetailCrmDataProvider;

Yii::import('frontend.share.components.xml.ShopXmlElement');

/**
 * Class RetailCrmController
 */
class RetailCrmController extends FController
{
  protected function beforeAction($action)
  {
    if( !empty(Yii::app()->log) )
      Yii::app()->log->getRoutes()[1]->enabled = false;

    return parent::beforeAction($action);
  }

  public function actionIcml()
  {
    Yii::app()->retailCrm->registerEventEndExportIcml();

    try
    {
      $criteria = new CDbCriteria();
      $dataProvider = new RetailCrmDataProvider($criteria);
      $dataProvider->catalogStructure = [
        'section',
        'type'
      ];
      $dataProvider->setShop(new ShopXmlElement('kupimvamvino.ru', 'kupimvamvino', 'http://kupimvamvino.ru'));

      $xmlBuilder = new RetailCrmXmlBuilder();
      $xmlBuilder->cacheDurationInSeconds = 3600 * 24;
      $xmlBuilder->dataProvider = $dataProvider;
      $xmlBuilder->setFilePath('f/xml/retail_crm.icml');
      $xmlBuilder->build();
      $xmlBuilder->render();
    }
    catch(CException $e)
    {
      Yii::app()->retailCrm->getLogger()->error($e->getMessage());
    }
  }
}