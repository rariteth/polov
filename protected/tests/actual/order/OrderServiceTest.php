<?php

namespace argilla\tests\actual\order;

use argilla\collection\components\FCollection;
use argilla\core\db\dbConnectionBridge\YiiDbConnection;
use argilla\modules\paymentSystem\components\PaymentSystemFactory;
use argilla\modules\paymentSystem\dataMapper\PaymentSystemTypeDataMapper;
use argilla\modules\paymentSystem\entity\Merchant;
use argilla\modules\paymentSystem\entity\PaymentSystemType;
use argilla\modules\paymentSystem\repository\MerchantRepository;
use argilla\modules\paymentSystem\tests\dataMapper\DbConnectionFactory;
use argilla\modules\paymentSystem\value\FieldSchema;
use argilla\modules\sberbankPayment\PaymentService;
use argilla\order\entity\Delivery;
use argilla\order\entity\Order;
use argilla\order\entity\Payment;
use argilla\tests\actual\order\components\sberbank\TestSberbankPaymentServiceFactory;
use FWebUser;
use Product;
use argilla\collection\FBasket;
use argilla\modules\remainder\components\PickpointManager;
use argilla\modules\remainder\models\Warehouse;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use ResponseData;

class OrderServiceTest extends TestCase
{
  private $testDbConnection;

  public function setUp()
  {
    $this->prepareEnvironment();

    $this->testDbConnection = DbConnectionFactory::create();

    $paymentSystemTypeDataMapper = new PaymentSystemTypeDataMapper(new YiiDbConnection($this->testDbConnection));
    $paymentSystemType = new PaymentSystemType();
    $paymentSystemType->setName('test');
    $paymentSystemType->setFactoryClass(PaymentService::class);
    $paymentSystemType->fieldList()->append((new FieldSchema())->setName('login'));
    $paymentSystemType->fieldList()->append((new FieldSchema())->setName('password'));
    $paymentSystemType->fieldList()->append((new FieldSchema())->setName('holdMode'));
    $paymentSystemTypeDataMapper->save($paymentSystemType);

    $merchantRepository = new MerchantRepository(new YiiDbConnection($this->testDbConnection));

    $merchant = new Merchant();
    $merchant->setId(1);
    $merchant->setName('test merchant');

    $factory = new PaymentSystemFactory(new YiiDbConnection($this->testDbConnection));
    $paymentSystem = $factory->createByTypeId(1, ['login' => 'loginTest', 'password' => 'passwordTest', 'holdMode' => true]);
    $merchant->setPaymentSystemsList([$paymentSystem]);

    $merchantRepository->save($merchant);
  }

  public function testListenOrderForm()
  {
    $response = $this->getMockBuilder(\Response::class)
      ->disableOriginalConstructor()
      ->setMethods(['json'])
      ->getMock();

    /** @var ResponseData|null $testResponseData */
    $testResponseData = null;

    $response->method('json')->willReturnCallback(function (ResponseData $responseData, $end = true) use (&$testResponseData) {
      $testResponseData = $responseData;
    });

    \Yii::app()->setComponent('response', $response);

    /** @var \OrderService|MockObject $orderService */
    $orderService = $this->createOrderService(['filterPaymentMethods']);

    $orderService->method('filterPaymentMethods')
      ->willReturn(0);

    $order = new \Order();
    $form = $this->createForm($order);

    $orderService->listenOrderForm($form);

    $encodedResponse = json_decode($testResponseData->getJson(), true);
    $this->assertEquals('sberbankPaymentUrl', $encodedResponse['redirect']);
  }

  public function testConfigureForm()
  {
     /** @var \OrderService|MockObject $orderService */
    $orderService = $this->createOrderService();

    $order = new \Order();
    $form = $this->createForm($order);

    $test = $form->getPaymentForm()->elements['payment_type_id']->items;

    $orderService->configureForm($form);

    $test = $form->getPaymentForm()->elements['payment_type_id']->items;

    $this->assertTrue(true);
  }

  private function createForm(\Order $order): \FOrderForm
  {
    \Yii::app()->request->setAjax([
      'Order' => [
        'phone' => '+7 (271) 341-23-41'
      ]
    ]);

    /** @var \FOrderForm $form */
    $form = $this->getMockBuilder(\FOrderForm::class)
      ->setMethods(['load', 'fillForm',  'loadFromSession'])
      ->setConstructorArgs(['OrderForm', new \Order()])
      //->disableOriginalConstructor()
      ->getMock();

/*    $form->expects($this->any())
      ->method('getDeliveryForm')
      ->will($this->returnCallback(function () {
        $form = new \FForm([], new \OrderDelivery());

        return $form;
      }));

    $form->expects($this->any())
      ->method('getPaymentForm')
      ->will($this->returnCallback(function () {
        $form = new \PayamentForm([], new \OrderPayment());
        $model = $form->model;

        $paymentType = new \OrderPaymentType();
        $paymentType->payment_system_type_id = 1;
        $model->paymentType = $paymentType;

        return $form;
      }));*/

    $paymentType = new \OrderPaymentType();
    $paymentType->payment_system_type_id = 1;
    $form->getPaymentForm()->model->payment_type_id = Payment::TYPE_CARD;
    $form->getPaymentForm()->model->paymentType = $paymentType;
    $form->getDeliveryForm()->model->delivery_type_id = Delivery::TYPE_SELF;
    $form->getDeliveryForm()->model->pickpoint_id = 1;

    //$test = $form->getPaymentForm()->elements['payment_type_id']->items;

    $form->model = $order;

    return $form;
  }

  private function createOrderService($moreMethods = []): \OrderService
  {
    /** @var FBasket|MockObject $basket */
    $basket = $this->getMockBuilder(FBasket::class)
      ->setConstructorArgs(['basket', ['offer'], false])
      //->disableOriginalConstructor()
      ->setMethods(['load'])
      ->getMock();

    $product = new Product();
    $product->id = 1;
    $product->name = 'test';
    $product->price = 200;

    $collection = $this->getMockBuilder(FCollection::class)
      ->setConstructorArgs(['basket', ['offer'], false])
      ->setMethods()
      ->getMock();

    $basket->collection = $collection;

    $methods = array_merge(['saveOrder'], $moreMethods);

    /** @var MockObject|\OrderService $orderService */
    $orderService = $this->getMockBuilder(\OrderService::class)
      ->setMethods($methods)
      ->setConstructorArgs([$basket])
      ->getMock();

    $orderService->expects($this->any())
      ->method('saveOrder')
      ->will($this->returnCallback(function (Order $order) {
        $order->setId(1);

        return $order;
      }));

    $pickpointManager = $this->createPickpointManager();
    $orderService->setPickpointManager($pickpointManager);

    return $orderService;
  }

  private function createPickpointManager(): PickpointManager
  {
    $pickpointManager = $this->getMockBuilder(PickpointManager::class)
      ->setMethods(['fillForm', 'getSelectedWarehouse'])
      ->disableOriginalConstructor()
      ->getMock();

    $pickpointManager->expects($this->any())
      ->method('fillForm')
      ->will($this->returnValue(0));

    $pickpointManager->expects($this->any())
      ->method('getSelectedWarehouse')
      ->will($this->returnCallback(function () {

        /** @var Warehouse|MockObject $warehouse */
        $warehouse = $this->getMockBuilder(Warehouse::class)
          ->setConstructorArgs([null])
          ->setMethods(['getDbConnection', 'attributeNames', 'save', 'getMetaData', 'getMerchant'])
          ->getMock();


        $warehouse->method('getMerchant')
          ->willReturn($this->createMerchant());

/*        $warehouse->expects($this->any())->method('getMetaData')->willReturnCallback(
          function () {
            $obj = new \stdClass();
            $obj->columns = ['merchant_id' => 'merchant_id'];

            return $obj;
          }
        );

        $warehouse->expects($this->any())
          ->method('attributeNames')
          ->will($this->returnValue(['merchant_id']));


        $warehouse->method('getDbConnection')
          ->will($this->returnValue(DbConnectionFactory::create()));

        $warehouse->merchant_id = 1;*/

        return $warehouse;
      }));

    return $pickpointManager;
  }

  private function prepareEnvironment()
  {
    $user = $this->getMockBuilder(FWebUser::class)->disableOriginalConstructor()->getMock();
    \Yii::app()->setComponent('user', $user);

    $session = new \CHttpSession();
    \Yii::app()->setComponent('session', $session);
  }

  private function createMerchant()
  {
    $merchant = new Merchant();
    $merchant->setId(1);
    $merchant->setName('test merchant');

    $factory = new PaymentSystemFactory(new YiiDbConnection($this->testDbConnection));
    $paymentSystem = $factory->createByTypeId(1, ['login' => 'loginTest', 'password' => 'passwordTest', 'holdMode' => true]);
    $paymentSystem->setFactoryClass(TestSberbankPaymentServiceFactory::class);
    $merchant->setPaymentSystemsList([$paymentSystem]);

    return $merchant;
  }

  public function tearDown()
  {
    $this->testDbConnection->commandBuilder->createSqlCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
    $this->testDbConnection->commandBuilder->createSqlCommand("TRUNCATE TABLE `{{merchant}}`")->execute();
    $this->testDbConnection->commandBuilder->createSqlCommand("TRUNCATE TABLE `{{payment_system}}`")->execute();
    $this->testDbConnection->commandBuilder->createSqlCommand("TRUNCATE TABLE `{{payment_system_type}}`")->execute();
    $this->testDbConnection->commandBuilder->createSqlCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
  }
}
