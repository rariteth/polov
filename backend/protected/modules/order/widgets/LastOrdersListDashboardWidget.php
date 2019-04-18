<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2019 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace backend\order\widgets;

use argilla\order\domains\Order;
use argilla\order\repository\OrderRepository;
use backend\dashboard\IDashboardWidget;

class LastOrdersListDashboardWidget implements IDashboardWidget
{
  public function render()
  {
    echo $this->createHtml();
  }

  public function isVisible()
  {
    return true;
  }

  private function createHtml()
  {
    $criteria = new \CDbCriteria();
    $criteria->order = 'date_create DESC';
    $criteria->limit = 5;

    $orderRepository = new OrderRepository();
    $orders = $orderRepository->getOrderList($criteria);

    $items = $this->renderItems($orders);

    return '<div class="box box-orders-info">
            <div class="box-header with-border">
              <h3 class="box-title">Последние заказы</h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body" style="">
              <div class="table-responsive">
                <table class="table no-margin">
                  <thead>
                  <tr>
                    <th>ID</th>
                    <th>Покупатель</th>
                    <th>Статус</th>
                    <th>Создан</th>
                    <th></th>
                  </tr>
                  </thead>
                  <tbody>
                  '.$items.'
                  </tbody>
                </table>
              </div>
              <!-- /.table-responsive -->
            </div>
            <!-- /.box-body -->
             <div class="box-footer text-center">
              <a href="/backend/order/order/" class="uppercase">Смотреть все заказы</a>
            </div>
            <!-- /.box-footer -->
          </div>';
  }

  /**
   * @param Order[] $orders
   *
   * @return string
   */
  private function renderItems(array $orders)
  {
    $items = [];
    foreach($orders as $order)
      $items[] = $this->renderItem($order);

    return implode("\n", $items);
  }

  private function renderItem(Order $order)
  {
    $status = '<span class="">'.$order->getStatus()->getName().'</span>';
    $date = $order->createdAt->format('d.m.Y H:i:s');
    $bayerName = $order->buyer->getName();

    return '      <tr>
                    <td><a href="/backend/order/order/update/'.$order->getId().'">'.$order->getId().'</a></td>
                    <td>'.$bayerName.'</td>
                    <td>'.$status.'</td>
                    <td>'.$date.'</td>
                    <td><a class="update btn btn-primary btn-flat btn-xs fa fa-pencil pull-right" title="Редактировать" rel="tooltip" href="/backend/order/order/update/'.$order->getId().'"><i class="icon-pencil"></i></a></td>
                  </tr>';
  }
}