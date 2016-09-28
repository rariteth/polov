<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class CreateActivizmOfferCommand extends BaseCreateOfferCommand
{
  public static function createProduct()
  {
    $element = new BaseOfferXmlElement();
    $element->setProperty('name', 111);
    return $element;
  }
}