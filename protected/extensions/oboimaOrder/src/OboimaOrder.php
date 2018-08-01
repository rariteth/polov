<?php
Yii::import('frontend.share.components.xml.AbstractXmlBuilder');
Yii::import('frontend.share.helpers.*');

class OboimaOrder extends AbstractXmlBuilder
{
  public $charset = self::CP1251;

  public $alwaysForce = true;

  /**
   * @var OrdersDataProvider
   */
  protected $dataProvider;

  public function buildXml()
  {
    $this->xmlWriter->startDocument('1.0', $this->charset);

    $this->createOrderSection();
    $this->xmlWriter->writeElement('items', null, null, false);
    $this->xmlWriter->writeRaw('<item sku="НТ000133733" name="SD3801 - Splendour - GRANDECO - ОБОИ" quantity="2 рул." variants="0" price="896" discount_percent="" summ_without_discount="1792" summ_with_discount="1792" Expected="" ReservedStock="" Shipped="" availability="" comment_for_customer=""/>');
    $this->xmlWriter->endElement();
/*    foreach($this->dataProvider->orderData() as $orderContainer)
    {
      //'<order guid="f49948e5-2e13-11e8-a903-005056be36ef" date="2018.03.22" number="0001" customer_notification="0" customer_guid="5beae22f-9927-11e6-b71c-005056be36ef" main_manager_guid="475349b8-c304-11e2-b6c6-005056af0002" second_manager_guid="00000000-0000-0000-0000-000000000000" designer_guid="00000000-0000-0000-0000-000000000000" designer_bonus="" referal_guid="00000000-0000-0000-0000-000000000000" referal_bonus="" referal_bonus_provider="" customer_region="Воронеж" SendToCabinetWithoutDiscount="0" delivery_method="" delivery_adress="" delivery_info="" prepaid_summ="" shipped="" debt="12916" invoice_availability="0" order_status="Принят" payment_status="Не оплачен">'

      $documentData = new CommerceMLOrderDocument($orderContainer);
      $documentData->writeXml($this->xmlWriter);
    }*/

    $this->end();
  }

  protected function createOrderSection()
  {
    $this->xmlWriter->writeElement('order', null, array(
      'guid' => 'h49948e5-2e13-11e8-a903-005056be36e2',
      'date' => '2018.07.22',
      'number' => '0003',
      'customer_notification' => '0',
      'customer_guid' => '5beae22f-9927-11e6-b71c-005056be36ef',
      'main_manager_guid' => '00000000-0000-0000-0000-000000000000',
      'second_manager_guid' => '00000000-0000-0000-0000-000000000000',
      'designer_guid' => '00000000-0000-0000-0000-000000000000',
      'designer_bonus' => '',
      'referal_guid' => '',
      'referal_bonus' => '',
      'referal_bonus_provider' => '',
      'customer_region' => 'Воронеж',
      'SendToCabinetWithoutDiscount' => '0',
      'delivery_method' => '',
      'delivery_adress' => '',
      'delivery_info' => '',
      'prepaid_summ' => '',
      'shipped' => '',
      'debt' => '12917',
      'invoice_availability' => '0',
      'order_status' => 'Принят',
      'payment_status' => 'Не оплачен',
    ), false);
  }


  protected function end()
  {
    $this->xmlWriter->endElement();
  }
}