<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\retailCrm\components;

use argilla\ext\retailCrm\components\xml\RetailCrmXmlBuilder;
use argilla\ext\retailCrm\components\xml\RetailCrmDataProvider;

use Yii, CException, CDbCriteria, ShopXmlElement;

Yii::import('frontend.share.components.xml.ShopXmlElement');

class RetailCrmXml
{
  /**
   * @var RetailCrmLogger
   */
  public $logger;

  /**
   * @var RetailCrmXmlBuilder
   */
  protected $builder;

  public function __construct()
  {
    $this->logger = new RetailCrmLogger('retail_crm.log', true, false);
    $this->logger->debug = false;
  }

  /**
   * @return RetailCrmXmlBuilder
   */
  public function getBuilder()
  {
    if( is_null($this->builder) )
    {
      $criteria = new CDbCriteria();
      $criteria->addCondition('t.price > 0');
      $dataProvider = new RetailCrmDataProvider($criteria);
      $dataProvider->catalogStructure = [
        'partition',
        'section',
        'type'
      ];
      $dataProvider->setShop(new ShopXmlElement('pro-uyut.ru', 'pro-uyut', 'http://pro-uyut.ru'));

      $this->builder = new RetailCrmXmlBuilder();
      $this->builder->dataProvider = $dataProvider;
    }

    return $this->builder;
  }

  public function buildXml()
  {
    try
    {
      $xmlBuilder = $this->getBuilder();
      $xmlBuilder->cacheDurationInSeconds = 3600 * 24;
      $xmlBuilder->setFilePath('f/xml/retail_crm.icml');
      $xmlBuilder->build();

    }
    catch(CException $e)
    {
      $this->logger->error($e->getMessage());
    }
  }

  public function renderXml()
  {
    $xmlBuilder = $this->getBuilder();
    $xmlBuilder->render();
  }
}