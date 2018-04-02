<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2013 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @var $this BOrderController
 * @var $model BOrder
 */
?>

<div class="group-view box box-primary">
  <div class="box-header">
    <i class="fa fa-credit-card"></i>
    <h3 class="box-title">Оплата заказа</h3>
    <div class="box-tools pull-right">
      <button type="button" class="btn btn-box-tool" data-widget="collapse">
        <i class="fa fa-minus"></i>
      </button>
    </div>
  </div>
  <div class="box-body">
    <?php $this->widget('BGridView', array(
      'dataProvider' => new CArrayDataProvider($model->payment ? array($model->payment) : array()),
      'template'     => "{filters}\n{items}\n{pagesize}\n{pager}\n{scripts}",
      'columns'      => array(
        array('name' => 'id', 'header' => '#', 'htmlOptions' => array('class' => 'span1 center')),
        array('name' => 'payment_id', 'header' => 'Оплата', 'value' => '$data ? $data->getTransactionUrl() : ""', 'type' => 'html'),
        array('name' => 'status', 'header' => 'Статус оплаты', 'value' => 'PlatronSystem::getStatus($data->status)'),
        array('name' => 'captured_status', 'header' => 'Статус клиринга'),
       // array('class' => 'BOrderPaymentColumn'),
      ),
    ));
    ?>
  </div>
</div>
