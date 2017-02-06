<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class CreateGoogleOfferCommand extends BaseCreateOfferCommand
{
  protected $data;

  protected $assignments;

  protected $images;

  protected $remainders;

  protected $offerParameters;

  protected $parameters;

  public function __construct($data, $assignments, $images, $remainders, $offerParameters, $parameters)
  {
    $this->data = $data;
    $this->assignments = array_shift($assignments);
    $this->images = array_shift($images);
    $this->remainders = $remainders;
    $this->offerParameters = $offerParameters;
    $this->parameters = $parameters;
  }

  public static function createOffer($offer, $product, $storage)
  {
    $data = [
      'id' => $offer['id'],
      'dump' => $offer['dump'],
      'url' => $product['url'],
      'price' => $offer['price'],
      'price_old' => $offer['price_old'],
      'name' => !empty($offer['name']) ? $offer['name'] : empty($product['name_site']) ? $product['name'] : $product['name_site'],
      'content' => empty($offer['content']) ? $product['notice'] : $offer['content'],
      'articul' => empty($offer['articul']) ? $product['articul'] : $offer['articul'],
    ];

    $assignments = Arr::getValue($storage, ['assignments', $product['id']], []);
    $images = Arr::getValue($storage, ['images', $product['id']], []);
    $remainders = Arr::getValue($storage, ['remainders', $product['id']], []);
    $offerParameters = Arr::getValue($storage, ['offerParameters', $offer['id']], []);
    $parameters = Arr::getValue($storage, ['parameters', $product['id']], []);

    $command = new static($data, $assignments, $images, $remainders, $offerParameters, $parameters);
    if(empty($command->getPrice()))
      return false;

    $element = new BaseOfferXmlElement();
    $element->setName('entry');

    $element->setProperty('title', $command->getName());
    $element->setProperty('link', $command->getUrl());
    $element->setProperty('summary', $command->getDescription());
    $element->setProperty('id', $command->getId());

    $element->setProperty('g:image_link', $command->getPicture());
    $element->setProperty('g:price', $command->getPrice());
    $element->setProperty('g:brand', $command->getVendor());
    $element->setProperty('g:mpn', $command->getVendorCode());
    $element->setProperty('g:availability', $command->getAvailable());
    $element->setProperty('g:condition', 'Новый');

    return $element;
  }

  public function getAvailable()
  {
    return (int)$this->get('dump') ? 'in stock' : 'out of stock';
  }

  public function getUrl($params = [])
  {
    $params = array_merge(['partition' => $this->assignments['partition_url'], 'url' => $this->get('url')], $params);
    $url = Yii::app()->createAbsoluteUrl('product/one', $params);
    $query = http_build_query([
      'utm_source' => 'google_merchant',
      'utm_medium' => 'cpc',
      'utm_campaign' => $this->get('url'),
      'utm_term' =>$this->get('id')
    ]);

    return XmlHelper::htmlentities($url.'?'.$query);
  }
}