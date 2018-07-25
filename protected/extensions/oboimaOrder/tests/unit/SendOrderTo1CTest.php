<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
use PHPUnit\Framework\TestCase;

class SendOrderTo1CTest extends TestCase
{
  public function testConnection()
  {
    $sendOrder = new \argilla\ext\oboimaOrder\SendOrderTo1C();
    $sendOrder->send($this->getOrder());

    $this->assertTrue(true);
  }

  private function getOrder()
  {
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

    return $order;
  }
}