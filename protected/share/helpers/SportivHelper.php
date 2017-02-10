<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class SportivHelper
{
  const PARTITION_ID_BIKES = 1;

  const PARTITION_ID_ACTIVE = 2;

  const PARTITION_ID_TOURISM = 3;

  const PARTITION_ID_FITNESS = 4;

  const PARTITION_ID_WINTER = 5;

  //Самокаты и беговелы
  const SECTION_ID_BEGOVEL = 1;

  //Велосипеды
  const SECTION_ID_BIKE = 3;

  //Аксессуары
  const SECTION_ID_ACCESSORY = 4;

  //Экипировка
  const SECTION_ID_EQUIPMENT = 5;

  //Запчасти
  const SECTION_ID_SPAREPART = 6;

  //Кардиотренажеры
  const SECTION_ID_CARDIO = 7;

  //Фитнес
  const SECTION_ID_FITNESS = 8;

  const SECTION_ID_POWER_EQUIPMENT = 9;

  const SECTION_ID_IRON = 10;

  const SECTION_ID_FIGHTING = 12;

  //Главный (SP)
  const WAREHOUSE_SYNC_ID_MAIN_SP = '02ed1431-63a0-11e1-addf-002421e58cde';

  //Поставщики (сторонние поставщики)
  const WAREHOUSE_SYNC_ID_THIRD_PARTY_VENDORS = '7053fa6d-7add-11e4-80fc-448a5b5dd583';

  //Орджоникидзе
  const WAREHOUSE_SYNC_ID_ORDZHONIKIDZE = '9268befa-00ba-11e2-ae21-002421e58cde';

  //Главный (MS)
  const WAREHOUSE_SYNC_ID_MAIN_MS = '9eda914f-0e0b-11e5-8113-448a5b5dd583';

  //Братиславская
  const WAREHOUSE_SYNC_ID_BRATISLAVSKAYA = 'b3ce1f12-4d76-11e6-811e-448a5b5dd583';

  const PARAM_ID_BIKES_MANUFACTURER = 38;

  //Внешний код параметров <Цвет универсал>. У различных параметров единый внешний код.
  const PARAM_SYNC_ID_COLOR_UNIVERSAL = 'ad42f9bd-5502-11e4-80f8-448a5b5dd583';

  const PARAM_ID_BIKES_COLOR_UNIVERSAL = 83;

  const PARAM_ID_TOURISM_COLOR_UNIVERSAL = 175;

  const PARAM_ID_WINTER_COLOR_UNIVERSAL = 297;

  const PARAM_LIST_PRODUCT_COLORS = [
    self::PARAM_ID_BIKES_COLOR_UNIVERSAL,
    self::PARAM_ID_TOURISM_COLOR_UNIVERSAL,
    self::PARAM_ID_WINTER_COLOR_UNIVERSAL,
  ];

  //параметр предложения - Размер универсал
  const PARAM_OFFER_SIZE_UNIVERSAL = 304;

  //Параметр предложения - Размер производителя
  const PARAM_OFFER_SIZE_MANUFACTURER = 305;

  //параметр предложения - Цвет универсал
  const PARAM_OFFER_COLOR_UNIVERSAL = 306;

  const GIFT_OFFER_TYPE = 'giftOffer';

  /**
   * Является ли склад главным
   *
   * @param $syncid
   *
   * @return bool
   */
  public static function isMainWarehouse($syncid)
  {
    return in_array($syncid, [static::WAREHOUSE_SYNC_ID_MAIN_MS, static::WAREHOUSE_SYNC_ID_MAIN_SP, static::WAREHOUSE_SYNC_ID_ORDZHONIKIDZE]);
  }

  /**
   * Проверяет переданный список остатков на наличие, на главных складах
   *
   * @param array $remainders
   *
   * @return bool
   */
  public static function isRemaindersOnMainStock(array $remainders)
  {
    $inMain = array_filter($remainders, function ($remainder)
    {
      return SportivHelper::isMainWarehouse($remainder['warehouse_id']) && (int)$remainder['amount'] > 0;
    });

    return !empty($inMain);
  }

  /**
   * Расчет стоимости доставки
   *
   * @param $product
   * @param $partition
   * @param $price
   *
   * @return string
   */
  public static function getDeliveryPrice($product, $partition, $price, $type = 2)
  {
    static $calculator;
    if( $calculator === null )
      $calculator = new \argilla\deliveryCalculator\domains\ProductDeliveryCalculator();

    return $calculator->getDeliverySum($product, $partition, $price, $type);
  }

  /**
   * Можно ли показывать проимечание по ростру
   *
   * @param Product $model
   *
   * @return bool
   */
  public static function allowedShowSizeNotice(Product $model)
  {
    if( !$model->isBike() )
      return false;

    foreach($model->getOffers(false) as $offer)
    {
      if( !empty($offer->getShortNamePart(2)) )
        return true;
    }

    return false;
  }

  /**
   * Можно ли показывать проимечание по ростру для предложения
   *
   * @param Product $model
   * @param ProductOffer $offer
   *
   * @return bool
   */
  public static function allowedShowSizeNoticeForOffer(Product $model, ProductOffer $offer)
  {
    if( !$model->isBike() )
      return false;

    if( !empty($offer->getShortNamePart(2)) )
      return true;

    return false;
  }

  public static function getDeliveryInfo(Product $product)
  {
    $grid = self::getDeliveryInfoTable($product);

    foreach($grid as $item)
    {
      if( $item['main'] )
        return $item;
    }

    return Arr::reset($grid);
  }

  public static function renderDeliveryInfo(Product $product)
  {
    $grid = self::getDeliveryInfoTable($product);

    $same = null;
    foreach($grid as $name => $item)
    {
      if( is_null($same) )
        $same = $item['time'];

      if( $same != $item['time'] )
      {
        $same = null;
        break;
      }
    }

    if( count($grid) == 1 || !is_null($same) )
    {
      echo Arr::reset($grid)['details'];
      return;
    }

    $html = '<table class="size-table m25"><tbody>';
    foreach($grid as $name => $item)
    {
      $html .= '<tr>';
      $html .= '<td>'.$name.'</td>';
      $html .= '<td>'.$item['details'].'</td>';
      $html .= '</tr>';
    }
    $html .= '</tbody></table>';

    echo $html;
  }

  private static function getDeliveryInfoTable(Product $product)
  {
    $dataGrid = self::deliveryGrid();

    $grid = [];
    $remainderList = $product->getRemainderList();
    if($remainderList === null)
      return $grid;

    foreach($product->getRemainderList()->getWarehouses() as $warehouse)
    {
      foreach($product->getRemainderList()->getOffers() as $offer)
      {
        if( !$product->getRemainderList()->getAmount($warehouse, $offer) )
          continue;

        if( self::isMainWarehouse($warehouse->getId()) )
          $grid[$offer->getShortName()] = $dataGrid['main'];
        elseif(empty($grid[$offer->getShortName()]))
          $grid[$offer->getShortName()] = $dataGrid['other'];
      }
    }

    return $grid;
  }

  private static function deliveryGrid()
  {
    return [
      'main' => [
        'time' => '1 день',
        'details' => 'Если заказ сделан до 16:00 - 1 день. Если заказ сделан после 16:00 - 2 дня.',
        'main' => true
      ],
      'other' => [
        'time' => 'от 2 по 4-х дней',
        'details' => 'Если заказ сделан до 16:00 - от 2 до 4-х дней. Если заказ сделан после 16:00 - от 3 до 5-ти дней.',
        'main' => false
      ]
    ];
  }
}