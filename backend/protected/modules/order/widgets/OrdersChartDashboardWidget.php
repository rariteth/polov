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
use DateTime, DateInterval, Yii;

class OrdersChartDashboardWidget implements IDashboardWidget
{
  private $periodMonth = 6;

  private $dateTimeFormat = 'Y-m-d H:i:s';

  /**
   * @throws \Exception
   */
  public function render()
  {
    $chartData = $this->createChartData($this->getDataList());
    $this->registerScript($chartData);
    echo $this->createHtml();
  }

  public function isVisible()
  {
    return true;
  }

  /**
   * @param \SplObjectStorage $list
   *
   * @return array
   */
  protected function createChartData(\SplObjectStorage $list)
  {
    $labels = [];
    $values = [];
    /**
     * @var DateTime $date
     * @var array $item
     */
    foreach($list as $date)
    {
      $formatter = new \CDateFormatter('ru_Ru');
      $labels[] =  $formatter->format('LLLL', $date->getTimestamp());
      $values[] = count($list[$date]);
    }

    $datasets = [[
      'fillColor' => 'rgba(210, 214, 222, 1)',
      'strokeColor' => 'rgba(210, 214, 222, 1)',
      'pointColor' => 'rgba(210, 214, 222, 1)',
      'pointStrokeColor' => '#c1c7d1',
      'pointHighlightFill' => '#fff',
      'pointHighlightStroke' => 'rgba(220,220,220,1)',
      'data' => $values
    ]];

    return [
      'labels' => $labels,
      'datasets' => $datasets
    ];
  }

  /**
   * @throws \Exception
   */
  private function getDataList()
  {
    $list = new \SplObjectStorage();

    list($begin, $end) = $this->getStatEndPeriod();

    $orders = $this->getOrderByPeriod($begin, $end);

    foreach($this->periodIterator($this->periodMonth) as $period)
    {
      $periodOrders = array_filter($orders, function (Order $order) use($period) {
        list($begin, $end) = $period;
        $orderCreated = $order->createdAt;

        return \TimeHelper::inInterval($begin, $end, $orderCreated, \TimeHelper::CONTAINS_BOTH_BORDER);
      });

      $list->attach($period[0], $periodOrders);
    }

    return $list;
  }

  /**
   * @return array
   * @throws \Exception
   */
  protected function getStatEndPeriod()
  {
    $arrayPeriod = iterator_to_array($this->periodIterator($this->periodMonth));
    $begin = reset($arrayPeriod)[0];
    $end = end($arrayPeriod)[1];

    return [$begin, $end];
  }

  /**
   * @param DateTime $begin
   * @param DateTime $end
   *
   * @return \argilla\order\domains\Order[]
   */
  protected function getOrderByPeriod(DateTime $begin, DateTime $end)
  {
    $daoOrderRepository = new OrderRepository();

    $criteria = new \CDbCriteria();
    $criteria->addBetweenCondition('date_create', $begin->format($this->dateTimeFormat), $end->format($this->dateTimeFormat));
    $orders = $daoOrderRepository->getOrderList($criteria);

    return $orders;
  }

  /**
   * @param $monthCount
   *
   * @return \Generator
   * @throws \Exception
   */
  private function periodIterator($monthCount)
  {
    /** @var DateTime $begin  */
    /** @var DateTime $end  */
    for($i = $monthCount - 1; $i >= 0; $i--)
    {
      $current = new DateTime();
      $current->sub(new DateInterval('P'.$i.'M'));

      $start = new DateTime();
      $start->setDate($current->format('Y'), $current->format('m'), 1);
      $start->setTime(0,0,0);

      $end = clone $start;
      $end->setDate($current->format('Y'), $current->format('m'), $current->format('t'));
      $end->setTime(23,59,59);

      yield [$start, $end];
    }
  }

  private function createHtml()
  {
    return '<div class="box box-order-chart">
            <div class="box-header with-border">
              <h3 class="box-title">График заказов за '.$this->periodMonth.' '.\Utils::plural($this->periodMonth, 'месяц,месяца,месяцев').'</h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
              </div>
            </div>
            <div class="box-body">
              <div class="chart">
                <canvas id="lineChart" style="height: 250px; width: 788px;" width="788" height="250"></canvas>
              </div>
            </div>
            <!-- /.box-body -->
          </div>';
  }

  private function registerScript($chartData)
  {
    Yii::app()->clientScript->registerScript(__CLASS__.'Script', "
    var areaChartData = ".json_encode($chartData)."

    var areaChartOptions = {
      //Boolean - If we should show the scale at all
      showScale               : true,
      //Boolean - Whether grid lines are shown across the chart
      scaleShowGridLines      : false,
      //String - Colour of the grid lines
      scaleGridLineColor      : 'rgba(0,0,0,.05)',
      //Number - Width of the grid lines
      scaleGridLineWidth      : 1,
      //Boolean - Whether to show horizontal lines (except X axis)
      scaleShowHorizontalLines: true,
      //Boolean - Whether to show vertical lines (except Y axis)
      scaleShowVerticalLines  : true,
      //Boolean - Whether the line is curved between points
      bezierCurve             : true,
      //Number - Tension of the bezier curve between points
      bezierCurveTension      : 0.3,
      //Boolean - Whether to show a dot for each point
      pointDot                : false,
      //Number - Radius of each point dot in pixels
      pointDotRadius          : 4,
      //Number - Pixel width of point dot stroke
      pointDotStrokeWidth     : 1,
      //Number - amount extra to add to the radius to cater for hit detection outside the drawn point
      pointHitDetectionRadius : 20,
      //Boolean - Whether to show a stroke for datasets
      datasetStroke           : true,
      //Number - Pixel width of dataset stroke
      datasetStrokeWidth      : 2,
      //Boolean - Whether to fill the dataset with a color
      datasetFill             : true,
      //String - A legend template
      legendTemplate          : '<ul class=\"<%=name.toLowerCase()%>-legend\"><% for (var i=0; i<datasets.length; i++){%><li><span style=\"background-color:<%=datasets[i].lineColor%>\"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>',
      //Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container
      maintainAspectRatio     : true,
      //Boolean - whether to make the chart responsive to window resizing
      responsive              : true
    }    
    
    //-------------
    //- LINE CHART -
    //--------------
    var lineChartCanvas          = $('#lineChart').get(0).getContext('2d')
    var lineChart                = new Chart(lineChartCanvas)
    var lineChartOptions         = areaChartOptions
    lineChartOptions.datasetFill = false
    lineChart.Line(areaChartData, lineChartOptions);
    ");
  }
}