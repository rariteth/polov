<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.xml
 */
namespace argilla\ext\retailCrm\components\xml;

use argilla\ext\retailCrm\components\RetailCrmLogger;
use \Yii;
Yii::import('frontend.share.components.xml.AbstractXmlBuilder');
Yii::import('frontend.share.helpers.*');
use \AbstractXmlBuilder, \XmlHelper, \Arr;

/**
 * Class RetailCrmXmlBuilder
 * @property RetailCrmDataProvider $dataProvider
 */
class RetailCrmXmlBuilder extends AbstractXmlBuilder
{
  public $debugLimit = null;

  private $offerCounter = 0;

  /**
   * @var RetailCrmLogger;
   */
  protected $logger;

  public function buildXml()
  {
    $this->xmlWriter->setIndent(true);
    $this->xmlWriter->startDocument('1.0', $this->charset);
    $this->xmlWriter->text('<!DOCTYPE yml_catalog SYSTEM "shops.dtd">'.PHP_EOL);
    $this->xmlWriter->startElement('yml_catalog');
    $this->xmlWriter->writeAttribute('date', date("Y-m-d H:i"));
    $this->xmlWriter->startElement('shop');

    $this->writeShopData();
    $this->writeCategories();
    $this->writeOffers();

    $this->xmlWriter->endElement();
    $this->xmlWriter->endElement();
  }

  public function setLogger($logger)
  {
    $this->logger = $logger;
  }

  protected function writeShopData()
  {
    foreach($this->dataProvider->getShopData() as $key => $value)
    {
      $this->xmlWriter->writeElement($key, XmlHelper::escape($value));
    }
  }

  protected function writeCategories()
  {
    $this->xmlWriter->startElement('categories');

    foreach($this->dataProvider->getCategories() as $attributes)
    {
      $this->setCategory($attributes);
    }

    $this->xmlWriter->endElement();
  }

  protected function setCategory($attributes = array())
  {
    $this->xmlWriter->startElement('category');
    $this->xmlWriter->writeAttribute('id', $attributes['id']);

    if( isset($attributes['parent']) )
    {
      $this->xmlWriter->writeAttribute('parentId', $attributes['parent']);
    }

    $this->xmlWriter->text($attributes['name']);

    $this->xmlWriter->endElement();
  }

  protected function writeOffers()
  {
    $st = 0;

    $this->xmlWriter->startElement('offers');
    foreach($this->dataProvider->getOffers() as $offersList)
    {
      foreach($offersList as $attributes)
      {
        $this->writeOffer($attributes);
        $this->watchBuffer();

        if( !is_null($this->logger) )
        {
          $this->logger->createDebugReport($attributes, $this->offerCounter++);
        }

        if( !empty($this->debugLimit) )
        {
          if( $st++ == $this->debugLimit )
            break 2;
        }
      }
    }
    $this->xmlWriter->endElement();
  }

  protected function writeOffer(array $offer)
  {
    $this->xmlWriter->startElement('offer');
    $this->xmlWriter->writeAttribute('id', $offer['id']);
    $this->xmlWriter->writeAttribute('productId', $offer['productId']);

    if( isset($offer['quantity']) )
      $this->xmlWriter->writeAttribute('quantity', $offer['quantity']);

    foreach(Arr::extract($offer, $this->getExtractKeys())  as $attribute => $value)
    {
      if( empty($value) )
        continue;

      switch($attribute)
      {
        case 'categories':
          foreach($value as $categoryId)
          {
            $this->xmlWriter->writeElement('categoryId', XmlHelper::escape($categoryId));
          }
          break;

        case 'unit':
          $this->xmlWriter->startElement('unit');
          foreach($value as $key => $item)
          {
            $this->xmlWriter->writeAttribute($key, $item);
          }
          $this->xmlWriter->endElement();

          break;

        default:
          $this->xmlWriter->writeElement($attribute, $value);
      }
    }

    $this->setParameters($offer);

    $this->xmlWriter->endElement();
  }

  protected function setParameters(array $offer)
  {
    if( empty($offer['params']) )
      return;

    foreach($offer['params'] as $param)
    {
      $this->xmlWriter->startElement('param');
      $this->xmlWriter->writeAttribute('name', XmlHelper::escape($param['name']));

      if( !empty($param['code']) )
        $this->xmlWriter->writeAttribute('code', XmlHelper::escape($param['code']));

      //$this->xmlWriter->text(XmlHelper::escape($param['value']));
      $this->xmlWriter->text($param['value']);

      $this->xmlWriter->endElement();
    }
  }

  protected function getExtractKeys()
  {
    return [
      'url',
      'price',
      'purchasePrice',
      'categories',
      'picture',
      'name',
      'xmlId',
      'productName',
      'vendor',
      'productActivity',
      'unit'
    ];
  }
}