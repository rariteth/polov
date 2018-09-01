<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
use PHPUnit\Framework\TestCase;

class OboimaApiTest extends TestCase
{
  protected $dao;

  /**
   * @var argilla\order\repository\OrderRepository
   */
  protected $repository;

  /**
   * @throws CDbException
   */
  public function setUp()
  {
    parent::setUp();

    $this->dao = new DaoOrder();
    $this->dao->insertOrderStatus([
      'id' => 1,
      'name' => 'Новый',
      'sysname' => 'new',
      'visible' => 1
    ]);

    $this->repository = new argilla\order\repository\OrderRepository();
    $this->repository->createOrder($this->getOrder());
  }

  public function testCreateNewOrder()
  {
    $xml = '<?xml version="1.0" encoding="windows-1251"?>
<order guid="6f678fd1-275d-11e8-899f-005056be36ef" date="2018.03.14" number="1282" customer_notification="0" customer_guid="8dc3316d-9c41-11e7-bf4a-005056be36ef" main_manager_guid="475349b8-c304-11e2-b6c6-005056af0002" second_manager_guid="00000000-0000-0000-0000-000000000000" designer_guid="00000000-0000-0000-0000-000000000000" designer_bonus="1260" referal_guid="00000000-0000-0000-0000-000000000000" referal_bonus="" referal_bonus_provider="" customer_region="Киров" SendToCabinetWithoutDiscount="0" delivery_method="ТК за счет клиента" delivery_adress="610000, Кировская обл, Киров г" delivery_info="получатель груза Тетерина Екатерина Евгеньевна  
паспорт 8708 30 58 01." prepaid_summ="4389" shipped="" debt="" invoice_availability="1" order_status="В работе" payment_status="Оплачен полностью, 4 389 руб.">
	<items>
		<item sku="HT000031394" name="69144000 - Pretty Lili - CASELIO - ОБОИ" quantity="3 рул." variants="0" price="1540" discount_percent="5" summ_without_discount="4620" summ_with_discount="4389" Expected="3" ReservedStock="" Shipped="" availability="Ожидается поступление: 3 рул.&lt;br&gt;&lt;br&gt;" comment_for_customer="в наличии"/>
	</items>
</order>';

    $_POST['xml'] = $xml;
    $api = new \oboima\api\import\ImportOrder();
    $response = $api->importOrder();

    $this->assertAttributeEquals('success', 'status', $response);
    $this->assertAttributeEquals('Добавлен', 'message', $response);
  }

  public function testUpdateOrder()
  {
    $order = $this->repository->getOrderByExternalId('4017');
    $this->assertEquals($order->getTotalSum(), 2000);

    $xml = '<?xml version="1.0" encoding="windows-1251"?><order guid="83cd69b2-9ac8-11e8-84ce-005056be36ef" date="2018.08.08" number="4017" customer_notification="0" customer_guid="f51fac26-9ad4-11e8-84ce-005056be36ef" main_manager_guid="cb90aaf0-b40b-11df-aa5e-90e6ba9d21e5" second_manager_guid="00000000-0000-0000-0000-000000000000" designer_guid="00000000-0000-0000-0000-000000000000" designer_bonus="" referal_guid="00000000-0000-0000-0000-000000000000" referal_bonus="" referal_bonus_provider="" customer_region="Калуга" SendToCabinetWithoutDiscount="0" delivery_method="Курьер" delivery_adress="" delivery_info="Калиниченко Давид Сергеевич 79807110008 Паспорт 86 03 635922 выдан 18.01.2004 ОВД г.Костомукши Республики Карелия" prepaid_summ="23280" shipped="23280" debt="" invoice_availability="1" order_status="Полностью отгружен" payment_status="Оплачен полностью, 23 280 руб.">    <items>        <item sku="НТ000071041" name="G56009 - Just 4 Kids - AURA - ОБОИ" quantity="4 рул." variants="0" price="3490" discount_percent="" summ_without_discount="13960" summ_with_discount="13960" Expected="" ReservedStock="" Shipped="4 рул." availability="&lt;br&gt;&lt;br&gt;Отгружено: 4 рул." comment_for_customer=""/>        <item sku="HT000015158" name="580-2 - Treboli - AURA - ОБОИ" quantity="4 рул." variants="0" price="2330" discount_percent="" summ_without_discount="9320" summ_with_discount="9320" Expected="" ReservedStock="" Shipped="4 рул." availability="&lt;br&gt;&lt;br&gt;Отгружено: 4 рул." comment_for_customer=""/>    </items></order>';
    $_POST['xml'] = $xml;
    $api = new \oboima\api\import\ImportOrder();
    $response = $api->importOrder();

    $this->assertAttributeEquals('success', 'status', $response);
    $this->assertAttributeEquals('Обновлен', 'message', $response);
    $order = $this->repository->getOrderByExternalId('83cd69b2-9ac8-11e8-84ce-005056be36ef');
    $this->assertEquals(count($order->getProducts()), 2);
    $this->assertEquals($order->getTotalSum(), 23280);
  }

  /*  public function testExportOrder()
    {
      $config = new \oboima\api\export\soap\SoapConfig();
      $client = new \oboima\api\export\soap\OboimaClient($config);
      //$guid = $client->exportOrder($this->getOrder());
      //$this->assertEmpty($guid);
    }*/


/*  '<?xml+version="1.0"+encoding="windows-1251"?>
<order+guid="229a1f34-ab90-11e8-9667-005056be36ef"+date="2018.08.29"+number="0022"+customer_notification="0"+customer_guid="ef521ef1-6a99-11e6-833c-005056be36ef"+main_manager_guid="8eed6fb0-8e29-11e8-885a-005056be36ef"+second_manager_guid="00000000-0000-0000-0000-000000000000"+designer_guid="00000000-0000-0000-0000-000000000000"+designer_bonus=""+referal_guid="00000000-0000-0000-0000-000000000000"+referal_bonus=""+referal_bonus_provider=""+customer_region="Рязань"+SendToCabinetWithoutDiscount="0"+delivery_method=""+delivery_adress=""+delivery_info=""+prepaid_summ=""+shipped=""+debt="4346"+invoice_availability="0"+order_status="Принят"+payment_status="Не+оплачен">
	<items>
		<item+sku="НТ000133700"+name="SD1006+-+Splendour+-+GRANDECO+-+ОБОИ"+quantity="3+рул."+variants="0"+price="903"+discount_percent=""+summ_without_discount="2709"+summ_with_discount="2709"+Expected=""+ReservedStock=""+Shipped=""+availability=""+comment_for_customer=""/>
		<item+sku="НТ000070135"+name="WED301+-+Winifred++-+Winifred+-+ОБОИ"+quantity="1+рул."+variants="0"+price="400"+discount_percent=""+summ_without_discount="400"+summ_with_discount="400"+Expected=""+ReservedStock=""+Shipped=""+availability=""+comment_for_customer=""/>
		<item+sku="НТ000070163"+name="WED330+-+Winifred++-+Winifred+-+ОБОИ"+quantity="1+рул."+variants="0"+price="400"+discount_percent=""+summ_without_discount="400"+summ_with_discount="400"+Expected=""+ReservedStock=""+Shipped=""+availability=""+comment_for_customer=""/>
		<item+sku="HT000012310"+name="56511+-+Farbenspiel+-+MARBURG+-+ОБОИ"+quantity="1+рул."+variants="0"+price="837"+discount_percent=""+summ_without_discount="837"+summ_with_discount="837"+Expected=""+ReservedStock=""+Shipped=""+availability=""+comment_for_customer=""/>
	</items>
</order>';*/

/*  public function testExportOrder()
  {
    $config = new \oboima\api\export\soap\SoapConfig();
    $client = new \oboima\api\export\soap\OboimaClient($config);
    //$guid = $client->exportOrder($this->getOrder());
    //$this->assertEmpty($guid);
  }*/

/*  public function testTest()
  {
    $config = new \oboima\api\export\soap\SoapConfig();
    $client = new \oboima\api\export\soap\OboimaClient($config);
    $pdfData = $client->getInvoicePrintForm('f2d84ab8-2a87-11e8-8430-005056be36ef');
    file_put_contents(GlobalConfig::instance()->rootPath.'/test.pdf', $pdfData);
  }*/

  /**
   * @throws CDbException
   * @throws WarningException
   */
  public function tearDown()
  {
    parent::tearDown();

    $clearTable = new \argilla\core\db\ClearTable();
    $clearTable->setTablesList([
      'order',
      'order_product',
      'order_product_history',
      'order_product_item',
      'order_delivery',
      'order_payment',
      'order_status'
    ]);
    $clearTable->clear();
  }

  private function getOrder()
  {
    $order = new \argilla\order\domains\Order();
    $order->setId(1);
    $order->setExternalId('4017');

    $buyer = new \argilla\order\domains\Buyer();
    $buyer->setName('Василий');
    $buyer->setPhone('+792023443223');
    $buyer->setEmail('test@test.ru');
    $buyer->setIp(Yii::app()->request->userHostAddress);
    $order->setBuyer($buyer);

    $product = new \argilla\order\domains\Product();
    $product->setName('SD3801 - Splendour - GRANDECO - ОБОИ test');
    $product->setPrice(1000);
    $product->setCount(2);
    $product->setPartitionId(1);
    $product->setGuid('HT000012409');

    $productItem = new \argilla\order\domains\ProductItem();
    $productItem->setType('comment');
    $productItem->setName('Комментарий');
    $productItem->setValue('test 1');

    $product->items()->addItem($productItem);
    $products = [$product];

    $order->setProducts($products);
    $order->calcSum();

    return $order;
  }
}