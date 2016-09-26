<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class CreateYandexOfferElementCommand
{
  /** @var  BaseYmlOfferElement */
  private $element;

  public static function create($data)
  {
    $assignments = array_shift($data['assignments']);

    $element = new static(new BaseYmlOfferElement());
    $element->set('id', $data['id']);
    $element->set('available', $data['dump'] ? 'true' : 'false');
    $element->set('vendorCode', $data['articul']);
    $element->setAssignments($assignments);
    $element->setUrl($data['url'], $assignments);
    $element->setPrices($data['price'], $data['price_old']);
    $element->setName($data['name'], $data['name_site']);
    $element->setDescription($data['notice']);
    $element->setPicture($data['images']);
    $element->set('currencyId', 'RUR');
    $element->setPickup($data['remainders']);
    $element->setCountry($data['parameters']);
    $element->setDeliveryOptions($data['remainders'], $data['price'], $assignments['partition_id'], $assignments['section_id']);
    $element->setSalesNotes($assignments['partition_id'], $assignments['section_id'], $data['special_price'], $data['gift'], $data['price']);
    $element->setParams($data['parameters']);

    return $element->element->toXmlElement();
  }

  public function setUrl($url, $assignments)
  {
    $url = Yii::app()->createAbsoluteUrl('product/one', [
      'partition' => $assignments['partition_url'],
      'url' => $url,
      'utm_source' => 'market',
      'utm_medium' => 'cpc',
      'utm_campaign' => $url,
    ]);
    $this->element->set('url', XmlHelper::htmlentities($url));
    return $this;
  }

  public function setPrices($price, $oldprice)
  {
    $this->element->set('price', $price);

    //размер скидки, должен быть от 5 до 95%
    if(!empty($oldprice) && $oldprice > $price)
    {
      $discount = (int)$price / (int)$oldprice;
      if($discount < 0.955 && $discount > 0.05)
        $this->element->set('oldprice', $oldprice);
    }

    return $this;
  }

  public function setName($name, $nameSite)
  {
    $name = empty($nameSite) ? $name : $nameSite;
    $this->element->set('name', XmlHelper::htmlentities($name));
    return $this;
  }

  public function setDescription($description)
  {
    $description = empty($description) ? null : trim(strip_tags($description));
    if($description)
      $this->element->set('description', XmlHelper::htmlentities($description));
    return $this;
  }

  public function setAssignments($a)
  {
    $this->setVendor($a['category_name'])
      ->setMarketCategory($a['section_market_category'],$a['type_market_category'],$a['collection_market_category'])
      ->setWarranty($a['category_warranty'])
      ->setCategoryId($a);
    return $this;
  }

  public function setVendor($vendor)
  {
    if(!empty($vendor))
      $this->element->set('vendor', $vendor);
    return $this;
  }

  public function setMarketCategory($section, $type, $collection)
  {
    array_map(function($category){
      if(!empty($category))
        $this->element->set('market_category', $category);
    },[$section, $type, $collection]);
    return $this;
  }

  public function setWarranty($warranty)
  {
    if(!empty($warranty))
      $this->element->set('manufacturer_warranty', empty($assignments['category_warranty']) ? null : 'true');
    return $this;
  }

  public function setCategoryId($assignments)
  {
    $currentCategory = null;
    array_map(function($category) use (&$currentCategory, $assignments){
      $currentCategory = !empty($assignments[$category . '_id']) ? $category : $currentCategory;
    }, ['section', 'type', 'collection']);

    $sid = $assignments['section_id'];
    $tid = $assignments['type_id'];
    $cid = $assignments['collection_id'];
    $bid = $assignments[$currentCategory . '_bitrix_id'];

    $categoryId =  XmlHelper::getCategoryId($sid, $tid, $cid, $bid);
    $this->element->set('categoryId', $categoryId);
    return $this;
  }

  public function setPicture($picture)
  {
    $picture = array_shift($picture);
    $picture = empty($picture) ? null : Yii::app()->homeUrl . 'f/product/' . $picture['name'];
    $this->element->set('picture', $picture);
    return $this;
  }

  public function setCountry($parameters)
  {
    if(!empty($parameters[SportivHelper::PARAM_ID_BIKES_MANUFACTURER]))
    {
      $countryParam = array_shift($parameters[SportivHelper::PARAM_ID_BIKES_MANUFACTURER]);
      $value = empty($countryParam['value']) ? null : $countryParam['value'];
      $this->element->set('country_of_origin', $value);
    }
    return $this;
  }

  public function setPickup($offers)
  {
    $pickup = 'false';
    foreach($offers as $offer)
    {
      if(isset($offer[SportivHelper::WAREHOUSE_SYNC_ID_ORDZHONIKIDZE]['amount']) && $offer[SportivHelper::WAREHOUSE_SYNC_ID_ORDZHONIKIDZE]['amount'] > 0)
      {
        $pickup = 'true';
        break;
      }
    }
    $this->element->set('pickup', $pickup);
    return;
  }

  /**
   * <delivery-options> - задаем по следующему принципу:
   *
   * ВЕЛОСИПЕДЫ:
   *  - в наличии на основных складах:  <option cost="0" days="1" order-before="16"/>
   *  - сторонние поставщики: <option cost="0" days="2-4" order-before="16"/>
   *
   * ТРЕНАЖЕРЫ:
   *  - основные склады: <option cost="400" days="1" order-before="16"/>
   *  - сторонние поставщики: <option cost="400" days="2-4" order-before="16"/>
   *
   *    КАРДИОТРЕНАЖЕРЫ
   *      - Цена от 15 000 и в наличии на основных складах: <option cost="0" days="1" order-before="16"/>
   *      - Цена от 15 000, сторонние поставщики: <option cost="0" days="2-4" order-before="16"/>
   *
   * ЗИМНИЙ СПОРТ & АКТИВНЫЙ ОТДЫХ & ТУРИЗМ:
   *  - в наличии на основынх складах: <option cost="300" days="1" order-before="16"/>
   *  - сторонние поставщики: <option cost="300" days="2-4" order-before="16"/>
   *
   *  - Цена товара выше 7 000 на основных складах: <option cost="0" days="1" order-before="16"/>
   *  - Цена товара меньше 7 000 у сторонних поставщиков: <option cost="0" days="2-4" order-before="16"/>
   *
   * @param $assignments
   *
   * @return $this
   */
  public function setDeliveryOptions($remainders, $price, $partition, $section)
  {
    $delivery = [
      'cost' => 400,
      'days' => '2-4',
      'order-before' => 16,
    ];

    if($partition == SportivHelper::PARTITION_ID_BIKES) {
      $delivery['cost'] = 0;
      $delivery['days'] = $this->isStoredInMainStorage($remainders) ? '1' : '2-4';
    } elseif ($partition == SportivHelper::PARTITION_ID_FITNESS) {
      $delivery['days'] = $this->isStoredInMainStorage($remainders) ? '1' : '2-4';
      $delivery['cost'] = ($section == SportivHelper::SECTION_ID_CARDIO && (int)$price > 15000) ? 0 : 400;
    } else {
      $delivery['cost'] = (int)$price > 7000 ? 0 : 300;
      $delivery['days'] = $this->isStoredInMainStorage($remainders) ? '1' : '2-4';
    }

    $this->element->set('delivery-options', ['name' => 'option', 'value' => null, 'attributes' => $delivery]);
    return;
  }

  public function setSalesNotes($partition, $section, $spiecialPrice, $gift, $price)
  {
    $note = null;
    if($section == SportivHelper::SECTION_ID_BIKE) {
      //Велосипеды
      $note = $spiecialPrice ? 'Финальные скидки сезона. Доставка без предоплаты' : 'Вернем 10% цены. Доставка без предоплаты';
    } elseif (in_array($section, [SportivHelper::SECTION_ID_EQUIPMENT, SportivHelper::SECTION_ID_ACCESSORY])) {
      $note = $spiecialPrice ? 'Финальные скидки сезона' : 'Нал., б/н, Visa/Mastercard без комиссии, кредит';
    } elseif($partition == SportivHelper::PARTITION_ID_FITNESS) {
      //Для тренажеров с признаком - Подарок ( в зависимости от цены)
      if($gift)
        $note = (int)$price < 15000 ? 'Вернем до 15% цены. Нал., б/н, карта без %,кредит' : 'Вернем до 15% цены. Доставка по Москве бесплатно';
      else
        $note = (int)$price < 1500 ? 'Нал., б/н, Visa/Mastercard без комиссии, кредит' : 'Доставка по Москве бесплатно.';

      //Для тренажеров с признаком Специальная цена. Если есть то перезаписывает.
      $note = $spiecialPrice ? 'Рассрочка, кредит, карты без %. Акции на сайте' : $note;
    }
    $this->element->set('sales_notes', $note);
    return $this;
  }

  public function setParams($params)
  {
    //Выбираем только параметры цвета
    $params = array_filter($params, function($key){
      $colorList = [
        SportivHelper::PARAM_ID_BIKES_COLOR_UNIVERSAL,
        SportivHelper::PARAM_ID_TOURISM_COLOR_UNIVERSAL,
        SportivHelper::PARAM_ID_WINTER_COLOR_UNIVERSAL
      ];
      return in_array($key, $colorList);
    }, ARRAY_FILTER_USE_KEY);

    foreach($params as $param)
    {
      foreach($param as $value)
      {
        $this->element->setParam($value['param_name'], $value['value']);
      }
    }
    return $this;
  }

  public function __construct($element)
  {
    $this->element = $element;
  }

  public function set($name, $value)
  {
    return $this->element->set($name, $value);
  }

  /**
   * Проверяет наличие товара на основных складах
   * @param $offers
   *
   * @return bool
   */
  protected function isStoredInMainStorage($offers)
  {
    foreach($offers as $offer)
    {
      $inMainStorage = array_filter($offer, function($remainder){
        return SportivHelper::isMainWarehouse($remainder['warehouse_id']) && $remainder['amount'] > 0;
      });
      if(!empty($inMainStorage))
        return true;
    }
    return false;
  }
}