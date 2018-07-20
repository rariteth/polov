<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
use PHPUnit\Framework\TestCase;

Yii::import('frontend.extensions.exportOrders.ExportOrderManager');

class ExportOrderManagerTest extends TestCase
{
  protected $dao;

  public function setUp()
  {
    parent::setUp();

    $orderRepository = new \argilla\order\repository\OrderRepository();

    $order = new \argilla\order\domains\Order();
    $order->setId(1);
    $order->setSum(2000);

    $buyer = new \argilla\order\domains\Buyer();
    $buyer->setName('Впсилий');
    $buyer->setPhone('+792023443223');
    $buyer->setEmail('test@test.ru');
    $order->setBuyer($buyer);

    $products = [];
    $product = new \argilla\order\domains\Product();
    $product->setName('Обои номер 1');
    $product->setSum(1000);
    $product->setCount(2);
    $product->setPartitionId(123);
    $products[] = $product;

    $order->setProducts($products);

    $orderRepository->createOrder($order);
  }

  public function testCreateOrders()
  {
    $exportOrderManager = new ExportOrderManager();
    $exportOrderManager->setOrderXmlBuilder(new CommerceMLOrder());
    $exportOrderManager->prepareExport();
    $exportOrderManager->export();
    //$exportOrderManager->render();

    $this->assertTrue(true);
  }

  public function tearDown()
  {
    parent::tearDown();

    Yii::import('frontend.extensions.argillaImport.components.writer.ClearTable');
    Yii::import('frontend.extensions.argillaImport.tests.components.DummyConsoleLogger');

    $clearTable = new ClearTable(new DummyConsoleLogger('test'));
    $clearTable->clear = true;
    $clearTable->clearTables = array(
      '{{order}}',
      '{{order_delivery}}',
      '{{order_payment}}',
      '{{order_product}}',
      '{{order_product_item}}',
      '{{order_history}}',
      '{{order_status_history}}',
      '{{order_product_history}}',

    );
    $clearTable->clear();
  }
}