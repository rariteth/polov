<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class CreateYandexOfferCommand extends BaseCreateOfferCommand
{
  public static $recommend;

  protected $data;

  protected $assignments;

  protected $images;

  protected $offers;

  protected $remainders;

  protected $parameters;

  /**
   * CreateOfferCommand constructor.
   */
  public function __construct($data, $assignments, $images, $offers, $remainders, $parameters)
  {
    $this->data = $data;
    $this->assignments = array_shift($assignments);
    $this->images = array_shift($images);
    $this->offers = $offers;
    $this->remainders = $remainders;
    $this->parameters = $parameters;
  }

  public static function createProduct($product, $storage)
  {
    $data = array_merge($product, [
      'name' => empty($product['name_site']) ? $product['name'] : $product['name_site'],
    ]);
    $assignments = Arr::getValue($storage, ['assignments', $product['id']], []);
    $images = Arr::getValue($storage, ['images', $product['id']], []);
    $offers = Arr::getValue($storage, ['offers', $product['id']], []);
    $remainders = Arr::getValue($storage, ['remainders', $product['id']], []);
    $parameters = Arr::getValue($storage, ['parameters', $product['id']], []);

    $command = new static($product, $assignments, $images, $offers, $remainders, $parameters);

    $element = new BaseOfferXmlElement();
    $element->setAttribute('id', $command->getId());
    $element->setAttribute('available', $command->getAvailable());
    $element->setProperty('url', $command->getUrl([
      'utm_source' => 'market',
      'utm_medium' => 'cpc',
      'utm_campaign' => $product['url'],
      'utm_term' => $product['id'],
    ]));
    $element->setProperty('price', $command->getPrice());
    $element->setProperty('oldprice', $command->getOldPrice());
    $element->setProperty('currencyId', $command->getCurrencyId());
    $element->setProperty('categoryId', $command->getCategoryId());
    $element->setProperty('market_category', $command->getMarketCategory());
    $element->setProperty('picture', $command->getPicture());
    $element->setProperty('pickup', $command->getPickup());
    $element->setProperty('delivery-options', $command->getDeliveryOptions());
    $element->setProperty('name', $command->getName());
    $element->setProperty('vendor', $command->getVendor());
    $element->setProperty('vendorCode', $command->getVendorCode());
    $element->setProperty('description', $command->getDescription());
    $element->setProperty('sales_notes', $command->getSalesNotes());
    $element->setProperty('manufacturer_warranty', $command->getManufacturerWarranty());
    $element->setProperty('country_of_origin', $command->getCountryOfOrigin());
    $element->setProperty('rec', $command->getRecommend());

    foreach($command->getParamColors() as $color)
      $element->setProperty('param', $color['value'], ['name' => 'Цвет']);

    return $element;
  }

  public function getPickup()
  {
    $offers = $this->remainders;
    foreach($offers as $offer)
    {
      if(isset($offer[SportivHelper::WAREHOUSE_SYNC_ID_ORDZHONIKIDZE]['amount']) && $offer[SportivHelper::WAREHOUSE_SYNC_ID_ORDZHONIKIDZE]['amount'] > 0)
      {
        return 'true';
      }
    }

    return 'false';
  }

  public function getSalesNotes()
  {
    $partition = $this->assignments['partition_id'];
    $section = $this->assignments['section_id'];
    $specialPrice = $this->get('special_price');
    $gift = $this->get('gift');
    $price = $this->get('price');

    $note = null;
    if($section == SportivHelper::SECTION_ID_BIKE) {
      //Велосипеды
      $note = $specialPrice ? 'Финальные скидки сезона. Доставка без предоплаты' : 'Вернем 10% цены. Доставка без предоплаты';
    } elseif (in_array($section, [SportivHelper::SECTION_ID_EQUIPMENT, SportivHelper::SECTION_ID_ACCESSORY])) {
      $note = $specialPrice ? 'Финальные скидки сезона' : 'Нал., б/н, Visa/Mastercard без комиссии, кредит';
    } elseif($partition == SportivHelper::PARTITION_ID_FITNESS) {
      //Для тренажеров с признаком - Подарок ( в зависимости от цены)
      if($gift)
        $note = (int)$price < 15000 ? 'Вернем до 15% цены. Нал., б/н, карта без %,кредит' : 'Вернем до 15% цены. Доставка по Москве бесплатно';
      else
        $note = (int)$price < 1500 ? 'Нал., б/н, Visa/Mastercard без комиссии, кредит' : 'Доставка по Москве бесплатно.';

      //Для тренажеров с признаком Специальная цена. Если есть то перезаписывает.
      $note = $specialPrice ? 'Рассрочка, кредит, карты без %. Акции на сайте' : $note;
    }
    return empty($note) ? false : $note;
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
  public function getDeliveryOptions()
  {
    $delivery = [
      'cost' => 400,
      'days' => '2-4',
      'order-before' => 16,
    ];

    $partition = $this->assignments['partition_id'];
    $section = $this->assignments['section_id'];
    $price = $this->getPrice();
    $remainders = $this->remainders;
    $specialPrice = $this->get('special_price') ? true : false;

    if($partition == SportivHelper::PARTITION_ID_BIKES) {
      $delivery['cost'] = 0;
      $delivery['days'] = $this->isStoredInMainStorage($remainders) ? '1' : '2-4';
    } elseif ($partition == SportivHelper::PARTITION_ID_FITNESS) {
      $delivery['days'] = $this->isStoredInMainStorage($remainders) ? '1' : '2-4';
      $delivery['cost'] = ($section == SportivHelper::SECTION_ID_CARDIO && (int)$price > 15000 && $specialPrice === false) ? 0 : 400;
    } else {
      $delivery['cost'] = (int)$price > 7000 ? 0 : 300;
      $delivery['days'] = $this->isStoredInMainStorage($remainders) ? '1' : '2-4';
    }
    return [['name' => 'option', 'value' => null, 'attributes' => $delivery]];
  }

  public function getRecommend()
  {
    if(self::$recommend === null) {
      $fp = fopen(Yii::getPathOfAlias('frontend') . '/../f/xml/yandex_recommends.csv', 'r');
      while(($data = fgetcsv($fp)) !== false) {
        if(count($data) < 2)
          continue;
        $id = array_shift($data);
        self::$recommend[$id] = join(', ', array_map('trim', $data));
      }
    }
    return isset(self::$recommend[$this->getId()]) ? self::$recommend[$this->getId()] : false;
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