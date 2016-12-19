<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class DeliveryDataProcessor
{
  protected $convertedData = [
    2 => [
      'name' => 'Доставка МКАД (Доставка в пределах МКАД)',
      'guid' => '892a2230-c292-11e6-8121-448a5b5dd583#a9ce3e76-b2b7-11e3-80c5-000c29296bfe'
    ],
    3 => [
      'name' => 'Доставка за МКАД (Доставка за пределами МКАД)',
      'guid' => '8a700bed-c291-11e6-8121-448a5b5dd583#ce9306a5-b2b7-11e3-80c5-000c29296bfe'
    ],
    4 => [
      'name' => 'Доставка ТК (Доставка транспортной компанией)',
      'guid' => 'a76da931-c292-11e6-8121-448a5b5dd583#5239500c-b2b7-11e3-80c5-000c29296bfe'
    ],
  ];

  protected $currentTypeId;

  protected $name;

  protected $guid = '';

  protected $price;

  public function __construct($deliveryData, $deliveryTypeData)
  {
    $this->currentTypeId = $deliveryData['delivery_type_id'];

    if( $this->currentTypeId == 2 && intval($deliveryData['distance']) > 0 )
    {
      $this->currentTypeId = 3;
    }

    if( isset($this->convertedData[$this->currentTypeId]) )
      $this->name = $this->convertedData[$this->currentTypeId]['name'];
    else
      $this->name = $deliveryTypeData[$this->currentTypeId]['name'];

    if( isset($this->convertedData[$this->currentTypeId]) )
      $this->guid = $this->convertedData[$this->currentTypeId]['guid'];

    $this->price = $deliveryData['delivery_price'];
  }

  public function getName()
  {
    return $this->name;
  }

  public function getProduct()
  {
    if( empty($this->guid) )
      return null;

    return [
      'id' => 'delivery',
      'name' => $this->getName(),
      'price' => $this->price,
      'sum' => $this->price,
      'count' => 1,
      'external_id' => $this->guid
    ];
  }
}