<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class YmlWriter extends BaseXmlWriter
{
  public function writeHeader()
  {
    $this->openMemory();
    $this->setIndent(true);
    $this->startDocument('1.0', 'utf-8');
    $this->text('<!DOCTYPE yml_catalog SYSTEM "shops.dtd">'.PHP_EOL);
    $this->startElement('yml_catalog');
    $this->writeAttribute('date', date('Y-m-d H:i'));
    $this->startElement('shop');
  }

  public function writeFooter()
  {
    $this->endElement();
    $this->endElement();
  }

  public function writeCurrencies(array $currencies)
  {
    $this->startElement('currencies');
    $this->writeElements($currencies);
    $this->endElement();
  }

  public function writeDeliveryOptions(array $deliveryOptions)
  {
    $this->startElement('delivery-options');
    $this->writeElements($deliveryOptions);
    $this->endElement();
  }

  public function writeOffers(Iterator $offers)
  {
    $this->startElement('offers');
    $this->writeElements($offers);
    $this->endElement();
  }

  public function writeCategories(Iterator $categories)
  {
    $this->startElement('categories');
    $this->writeElements($categories);
    $this->endElement();
  }
}