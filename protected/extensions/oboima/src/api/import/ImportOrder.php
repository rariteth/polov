<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace oboima\api\import;

use argilla\order\domains\Delivery;
use argilla\order\domains\Order;
use argilla\order\domains\Product;
use argilla\order\entity\Buyer;
use argilla\order\entity\ProductItem;
use argilla\order\services\FillExtendedProductData;
use argilla\order\services\MergeOrder;
use oboima\api\response\XmlResponse;
use XMLReader, Exception;

class ImportOrder extends AbstractImportXml
{
  /**
   * @return XmlResponse
   */
  public function importOrder()
  {
    $response = new XmlResponse();
    try
    {
      $reader = $this->createXmlReader();
      $order = $this->createOrder($reader);

      $mergeOrder = new MergeOrder();

      if( $orderId = $mergeOrder->tryCreateNewOrder($order) )
      {
        $message = 'Добавлен';
      }
      else
      {
        $mergeOrder->mergeWithAllReplace($order);
        $message = 'Обновлен';
      }

      $response->success($message);
    }
    catch(Exception $exception)
    {
      $response->error($exception->getMessage());
    }

    return $response;
  }

  protected function bindOrderWithUser(Order $order)
  {
    if( !($userGuid = $order->getBuyer()->getGuid()) )
      return;

    $daoUser = new \DaoUser();
    if( !($userData = $daoUser->getUserByAttributes(['external_id' => $userGuid])) )
      return;

    $order->getBuyer()->setId($userData['id']);
  }

  /**
   * @param \FilterXmlReader $reader
   *
   * @return Order
   */
  private function createOrder(\FilterXmlReader $reader)
  {
    $order = new Order();
    $reader->setFilters([
      new \XmlFilter('order', function (XMLReader $reader) use($order) {
        $order->setCreatedAt(\DateTime::createFromFormat('Y.m.d H:i:s', $reader->getAttribute('date').' 00:00:00'));
        $order->setExternalId($reader->getAttribute('guid'));

        $delivery = new Delivery();
        $delivery->setName($reader->getAttribute('delivery_method'));
        $delivery->setAddress($reader->getAttribute('delivery_adress'));
        $order->setDelivery($delivery);

        $buyer = new Buyer();
        $buyer->setGuid($reader->getAttribute('customer_guid'));
        $order->setBuyer($buyer);

        $this->bindOrderWithUser($order);

        $order->setCustomField('number', $reader->getAttribute('number'));
        $order->setCustomField('customer_notification', $reader->getAttribute('customer_notification'));
        //$order->setCustomField('customerGuid', $reader->getAttribute('customer_guid'));
        $order->setCustomField('main_manager_guid', $reader->getAttribute('main_manager_guid'));
        $order->setCustomField('second_manager_guid', $reader->getAttribute('second_manager_guid'));
        $order->setCustomField('designer_guid', $reader->getAttribute('designer_guid'));
        $order->setCustomField('designer_bonus', $reader->getAttribute('designer_bonus'));
        $order->setCustomField('referal_bonus_provider', $reader->getAttribute('referal_bonus_provider'));
        $order->setCustomField('customer_region', $reader->getAttribute('customer_region'));
        $order->setCustomField('SendToCabinetWithoutDiscount', $reader->getAttribute('SendToCabinetWithoutDiscount'));
        $order->setCustomField('delivery_info', $reader->getAttribute('delivery_info'));
        $order->setCustomField('prepaid_summ', $reader->getAttribute('prepaid_summ'));
        $order->setCustomField('shipped', $reader->getAttribute('shipped'));
        $order->setCustomField('debt', $reader->getAttribute('debt'));
        $order->setCustomField('invoice_availability', $reader->getAttribute('invoice_availability'));

        $order->setCustomField('statusForUser', $reader->getAttribute('order_status'));
        $order->setCustomField('payment_status', $reader->getAttribute('payment_status'));
      }),

      new \XmlFilter('order.items.item', function (XMLReader $reader) use($order) {
        $product = new Product();
        $product->setName($reader->getAttribute('name'));
        $product->setGuid($reader->getAttribute('sku'));

        $quantity = preg_replace('/[^0-9]/', '', $reader->getAttribute('quantity'));
        $sumWithDiscount = (float) $reader->getAttribute('summ_with_discount');
        $sumWithoutDiscount = (float) $reader->getAttribute('summ_without_discount');
        $priceWithoutDiscount = (float) $reader->getAttribute('price');

        $priceDiscount = 0;
        if( $sumWithoutDiscount > $sumWithDiscount )
        {
          $priceDiscount = ($sumWithoutDiscount - $sumWithDiscount) / $quantity;
        }

        $product->setCount($quantity);
        $product->setSum($sumWithDiscount);
        $product->setPrice($priceWithoutDiscount);
        $product->setDiscount($priceDiscount);

        $itemComment = new ProductItem();
        $itemComment->setType('customParameter');
        $itemComment->setName('Комментарий');
        $itemComment->setValue($reader->getAttribute('comment_for_customer'));
        $product->items()->addItem($itemComment);

        $itemExpected = new ProductItem();
        $itemExpected->setType('Expected');
        $itemExpected->setValue($reader->getAttribute('Expected'));
        $product->items()->addItem($itemExpected);

        $itemReservedStock = new ProductItem();
        $itemReservedStock->setType('ReservedStock');
        $itemReservedStock->setValue($reader->getAttribute('ReservedStock'));
        $product->items()->addItem($itemReservedStock);

        $itemShipped = new ProductItem();
        $itemShipped->setType('Shipped');
        $itemShipped->setValue($reader->getAttribute('Shipped'));
        $product->items()->addItem($itemShipped);

        $itemAvailability = new ProductItem();
        $itemAvailability->setType('availability');
        $itemAvailability->setValue($reader->getAttribute('availability'));
        $product->items()->addItem($itemAvailability);

        $itemVariants = new ProductItem();
        $itemVariants->setType('variants');
        $itemVariants->setValue($reader->getAttribute('variants'));
        $product->items()->addItem($itemVariants);

        $order->addProduct($product);
        $reader->nextAndFixPath();
      }),
    ]);

    $this->fillExtendedProductData($order);

    return $order;
  }

  private function fillExtendedProductData(Order $order)
  {
    $fillProduct = new FillExtendedProductData();
    $fillProduct->fillProductDataBySyncId($order);
  }
}