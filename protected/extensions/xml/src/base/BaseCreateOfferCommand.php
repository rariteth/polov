<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 */
abstract class BaseCreateOfferCommand
{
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
    $oldprice = (float) $this->get('price_old');
    return ($oldprice > $price) && ($price / $oldprice < 0.955) ? $oldprice : false;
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
    //$bid = $assignments[$currentCategory . '_bitrix_id'];
    return XmlHelper::getCategoryId($sid, $tid, $cid);
  }

  public function getMarketCategory()
  {
    $market = [
      $this->assignments['section_name'],
      $this->assignments['type_name'],
      $this->assignments['collection_name'],
    ];

    $category = array_reduce($market, function($category, $item){
      return empty($item) ? $category : $item;
    }, null);

    return $category ? : false;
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
    if($this->assignments['partition_id'] == 4/*SportivHelper::PARTITION_ID_FITNESS*/)
      return 400;

    return (int) $this->get('price') > 10000 ? false : 400;
  }

  public function getName()
  {
    $name = $this->get('name');
    return XmlHelper::htmlentities($name);
  }

  /**
   * Производитель
   * @return bool|string
   */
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
    $description = $this->get('content');
    $description = empty($description) ? null : trim(strip_tags($this->data['content']));
    return empty($description) ? false : XmlHelper::htmlentities($description);
  }

  public function getSalesNotes()
  {
    return false;
  }

  /**
   * Гарантия производителя
   * @return bool|string
   */
  public function getManufacturerWarranty()
  {
    return empty($this->assignments['category_warranty']) ? false : 'true';
  }

  /**
   * Страна производителя
   * @return bool
   */
  public function getCountryOfOrigin()
  {
    $parameters = $this->parameters;
    if(!empty($parameters[38/*SportivHelper::PARAM_ID_BIKES_MANUFACTURER*/]))
    {
      $countryParam = reset($parameters[38/*SportivHelper::PARAM_ID_BIKES_MANUFACTURER*/]);
      return empty($countryParam['value']) ? false : $countryParam['value'];
    }
    return false;
  }

  /**
   * Возвращает параметр цвета товара
   * @return array|mixed
   */
  public function getParamColors()
  {
    $colors = array_filter($this->parameters, function($key){
      return in_array($key, [83, 175, 297]/*SportivHelper::PARAM_LIST_PRODUCT_COLORS*/);
    }, ARRAY_FILTER_USE_KEY);

    return empty($colors) ? [] : reset($colors);
  }

  /**
   * Возвращает параметр <Размер производителя>
   * Параметр задается для торговых предложений
   * @return array|mixed
   */
  public function getOfferSizeManufacturer()
  {
    $sizes = array_filter($this->offerParameters, function($key){
      return $key == 305/*SportivHelper::PARAM_OFFER_SIZE_MANUFACTURER*/;
    }, ARRAY_FILTER_USE_KEY);

    return empty($sizes) ? [] : reset($sizes);
  }

  /**
   * Возвращает параметр <Цвет универсал>
   * Параметр задается для торговых предложений
   * @return array|mixed
   */
  public function getOfferSizeUniversal()
  {
    $sizes = array_filter($this->offerParameters, function($key){
      return $key == 304/*SportivHelper::PARAM_OFFER_SIZE_UNIVERSAL*/;
    }, ARRAY_FILTER_USE_KEY);

    return empty($sizes) ? [] : reset($sizes);
  }

  public function get($property)
  {
    $value = isset($this->data[$property]) ? $this->data[$property] : false;
    return empty($value) ? false : $value;
  }
}