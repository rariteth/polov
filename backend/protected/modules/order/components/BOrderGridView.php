<?php
class BOrderGridView extends BGridView
{
  use \argilla\core\grid\ImportGridTrait;

  public $template = "<div class='box box-default filters {is-collapsed}'>{filters}</div>
                      <div class='box box-default'>
                        <div class='box-body'>
                          <div class='row margin-bottom'>
                            <div class='col-sm-5'>{summary}</div>
                            <div class='col-sm-7'>{buttons}</div>
                          </div>
                          <div class='row'><div class='col-sm-12'><div class='table-responsive' id='table-responsive'>{items}</div></div></div>
                          <div class='row'><div class='col-sm-12'>{total}</div></div>
                          <div class='row'>
                            <div class='col-sm-1'>{pagesize}</div>
                            <div class='col-sm-11'>{pager}</div>
                          </div>
                          <div class='row'><div class='col-sm-12'>{buttons}</div></div>
                        </div>
                      </div>{scripts}";

  /**
   * @throws CDbException
   * @throws CException
   */
  public function renderTotal()
  {
    list($orderSum, $deliverySum, $totalSum) = $this->getSumList();

    echo '<div style="margin-bottom: 20px">';
    echo '<div>Сумма покупок: <b>'.PriceHelper::price($totalSum, ' руб.', 0).'</b></div>';
    echo '</div>';
  }

  /**
   * @return mixed
   * @throws CDbException
   * @throws CException
   */
  private function getSumList()
  {
    /** @var BOrder $filter */
    $filter = $this->filter;
    $criteria = clone $this->dataProvider->criteria;
    $criteria->select = 'SUM(sum) AS orderSum, SUM(delivery_price) AS orderDeliverySum';
    $criteria->join = ' LEFT OUTER JOIN '.BOrderDelivery::table().' AS d ON id = d.order_id ';

    $data = $filter->getDbConnection()->commandBuilder->createFindCommand($filter->tableName(), $criteria)->queryRow();

    $orderSum = Arr::get($data, 'orderSum', 0);
    $orderDeliverySum = Arr::get($data, 'orderDeliverySum', 0);

    return [$orderSum, $orderDeliverySum, $orderSum + $orderDeliverySum] ;
  }
}