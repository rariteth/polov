<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class CreateOfferCommand
{
  protected $data;

  protected $assignments;

  protected $offer;

  protected $product;

  protected $images;

  protected $remainders;

  protected $parameters;

  /**
   * CreateOfferCommand constructor.
   */
  public function __construct($data, $assignments, $offer, $product, $images = [], $remainders = [], $parameters = [])
  {
    $this->data = $data;
    $this->assignments = array_shift($assignments);
    $this->offer = $offer;
    $this->product = $product;
    $this->images = array_shift($images);
    $this->remainders = $remainders;
    $this->parameters = $parameters;
  }

  public static function create($offer, $assignments, $product, $images, $remainders, $parameters)
  {
    $data = [
      'id' => $offer['id'],
      'dump' => $offer['dump'],
      'url' => $product['url'],
      'price' => $offer['price'],
      'price_old' => $offer['price_old'],
      'name' => $offer['name'],
      'notice' => empty($offer['content']) ? $product['notice'] : $offer['content'],
      'articul' => $product['articul'],
    ];

    $command = new static($data, $assignments, $offer, $product, $images, $remainders, $parameters);

    $element = new BaseOfferXmlElement();
    $element->setAttribute('id', $command->getId());
    $element->setAttribute('available', $command->getAvailable());
    $element->setProperty('url', $command->getUrl(['#' => $command->getId()]));
    $element->setProperty('price', $command->getPrice());
    $element->setProperty('oldprice', $command->getOldPrice());
    $element->setProperty('categoryId', $command->getCategoryId());
    $element->setProperty('picture', $command->getPicture());
    $element->setProperty('vendor', $command->getVendor());
    $element->setProperty('name', $command->getName());
    $element->setProperty('description', $command->getDescription());

    return $element;
  }


  public function getId()
  {
    return (int)$this->get('id');
  }

  public function getAvailable()
  {
    return (int)$this->get('dump') ? 'true' : 'false';
  }

  public function getUrl($params = [])
  {
    $params = array_merge(['partition' => $this->assignments['partition_url'], 'url' => $this->get('url')], $params);
    $url = Yii::app()->createAbsoluteUrl('product/one', $params);
    return XmlHelper::htmlentities($url);
  }

  public function getPrice()
  {
    $price = $this->get('price');
    return $price ? floatval($price) : false;
  }

  public function getOldPrice()
  {
    $price = (float) $this->get('price');
    $oldprice = (float) $this->get('price');
    return $oldprice > $price ? $oldprice : false;
  }

  public function getCurrencyId()
  {
    return 'RUR';
  }

  public function getCategoryId()
  {
    $assignments = $this->assignments;

    //Выбираем префикс, последней проставленной привязки из section, type, assignment
    $currentCategory = null;
    array_map(function($category) use (&$currentCategory, $assignments){
      $currentCategory = !empty($assignments[$category . '_id']) ? $category : $currentCategory;
    }, ['section', 'type', 'collection']);

    $sid = $assignments['section_id'];
    $tid = $assignments['type_id'];
    $cid = $assignments['collection_id'];
    $bid = $assignments[$currentCategory . '_bitrix_id'];
    return XmlHelper::getCategoryId($sid, $tid, $cid, $bid);
  }

  public function getMarketCategory()
  {
    $a = $this->assignments;
    $marketCategory = null;

    array_map(function($category) use ($marketCategory){
      if(!empty($category))
        $marketCategory = $category;
    },[$a['section_market_category'], $a['type_market_category'], $a['collection_market_category']]);

    return empty($marketCategory) ? false : $marketCategory;
  }

  public function getPicture()
  {
    $picture = $this->images;
    if(empty($picture)) return false;
    $picture = empty($picture) ? false : Yii::app()->homeUrl . 'f/product/' . $picture['name'];
    return $picture === false ? false : XmlHelper::htmlentities($picture);
  }

  public function getPickup()
  {
    return false;
  }

  public function getDeliveryOptions()
  {
    return false;
  }

  public function getName()
  {
    $name = $this->get('name');
    return XmlHelper::htmlentities($name);
  }

  public function getVendor()
  {
    $vendor = empty($this->assignments['category_name']) ? false : $this->assignments['category_name'];
    return $vendor === false ? false : XmlHelper::htmlentities($vendor);
  }

  public function getVendorCode()
  {
    return $this->get('articul');
  }

  public function getDescription()
  {
    $description = $this->get('notice');
    $description = empty($description) ? null : trim(strip_tags($this->data['notice']));
    return empty($description) ? false : XmlHelper::htmlentities($description);
  }

  public function getSalesNotes()
  {
    return false;
  }

  public function getManufacturerWarranty()
  {
    return empty($this->assignments['category_warranty']) ? false : 'true';
  }

  public function getCountryOfOrigin()
  {
    $parameters = $this->parameters;
    if(!empty($parameters[SportivHelper::PARAM_ID_BIKES_MANUFACTURER]))
    {
      $countryParam = array_shift($parameters[SportivHelper::PARAM_ID_BIKES_MANUFACTURER]);
      return empty($countryParam['value']) ? false : $countryParam['value'];
    }
    return false;
  }

  public function get($property)
  {
    $value = isset($this->data[$property]) ? $this->data[$property] : false;
    return empty($value) ? false : $value;
  }
}