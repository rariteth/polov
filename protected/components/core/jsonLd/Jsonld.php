<?php
/**
 * Пример использования в карточке:
 *
 * Jsonld::register(
 *   (new \argilla\core\jsonLd\Product())
 *     ->setName($productModel->getName())
 *     ->addImage(Yii::app()->request->hostInfo.$productModel->getImage()->big)
 *     ->setDescription($productModel->content ? $productModel->content : $productModel->notice)
 *     ->setBrand( !empty($productModel->category) ? $productModel->category->name : null)
 *     ->addOffer(
 *        (new \argilla\core\jsonLd\Offer())
 *          ->setUrl($this->getCurrentAbsoluteUrl())
 *          ->setPrice($productModel->getPrice())
 *          ->setAvailability($productModel->isAvailable() ? \argilla\core\jsonLd\Offer::AVAILABLE : \argilla\core\jsonLd\Offer::NOT_AVAILABLE)
 *          ->setPriceValidUntil((new DateTime())->add(new DateInterval('P60D'))) // текущая дата + 60 дней
 *      )
 * );
 *
 * Пример использования на разводной:
 *
 * if( $price = $this->getFilter()->elements()->getByKey('price') )
 * {
 *   Jsonld::register(
 *    (new \argilla\core\jsonLd\Product())
 *      ->setName($data['header'])
 *      ->addOffer(
 *        (new AggregateOffer())
 *          ->setLowPrice($price->getMinValue())
 *          ->setHighPrice($price->getMaxValue())
 *          ->setOfferCount($dataProvider->getTotalItemCount())
 *       )
 *    );
 *  }
 */
namespace argilla\core\jsonLd;

use argilla\core\jsonLd\interfaces\JsonLdElementInterface;
use Yii, CClientScript;

class Jsonld
{
  public static function register(JsonLdElementInterface $element)
  {
    $element->validate();

    Yii::app()->clientScript->registerScript(
      get_class($element).'#JsonldScript',
      json_encode(self::create($element, true)),
      CClientScript::POS_HEAD, ['type' => 'application/ld+json']);
  }

  public static function create(JsonLdElementInterface $element, $withContext = false)
  {
    $attributesList = [];
    if( $withContext )
      $attributesList['@context'] = 'https://schema.org/';
    $attributesList['@type'] = $element->getType();

    foreach($element->getFields() as $name => $value)
    {
      $attributesList[$name] = $value;
    }

    return $attributesList;
  }
}