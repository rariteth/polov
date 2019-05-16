<?php

namespace backend\components\alert;

use Yii, CApplicationComponent, TbAlert, CHtml;
use Exception;

Yii::import('ext.bootstrap.widgets.TbAlert');

class Alert extends CApplicationComponent
{
  const TYPE_SUCCESS = TbAlert::TYPE_SUCCESS;
  const TYPE_INFO = TbAlert::TYPE_INFO;
  const TYPE_WARNING = TbAlert::TYPE_WARNING;
  const TYPE_ERROR = TbAlert::TYPE_ERROR;
  const TYPE_DANGER = TbAlert::TYPE_DANGER;

  private $repository;

  public function __construct()
  {
    $this->repository = new AlertRepository();
  }

  public function danger($message, $setOnDashbord = false, $details = null)
  {
    if( $setOnDashbord )
      $this->setOnDashboard(self::TYPE_DANGER, $message, $details);

    $this->setAlert($message, self::TYPE_DANGER);
  }

  public function error($message, $setOnDashbord = false, $details = null)
  {
    if( $setOnDashbord )
      $this->setOnDashboard(self::TYPE_ERROR, $message, $details);

    $this->setAlert($message, self::TYPE_ERROR);
  }

  public function warning($message, $setOnDashbord = false, $details = null)
  {
    if( $setOnDashbord )
      $this->setOnDashboard(self::TYPE_WARNING, $message, $details);

    $this->setAlert($message, self::TYPE_WARNING);
  }

  public function info($message, $setOnDashbord = false, $details = null)
  {
    if( $setOnDashbord )
      $this->setOnDashboard(self::TYPE_INFO, $message, $details);

    $this->setAlert($message, self::TYPE_INFO);
  }

  public function success($message, $setOnDashbord = false, $details = null)
  {
    if( $setOnDashbord )
      $this->setOnDashboard(self::TYPE_SUCCESS, $message, $details);

    $this->setAlert($message, self::TYPE_SUCCESS);
  }

  /**
   * @return AlertCounter
   */
  public function getCounter()
  {
    return $this->repository->getCounter();
  }

  public function setOnDashboard($type, $message, $details)
  {
    $this->repository->addOrUpdate($type, $message, $details);
  }

  /**
   * @throws Exception
   */
  public function renderAlertWidget()
  {
    echo CHtml::openTag('div', ['id' => 'flash-message', 'class' => 'flash']);
    Yii::app()->controller->widget(TbAlert::class, [
      'alerts' => [
        TbAlert::TYPE_SUCCESS => [
          'htmlOptions' => ['class' => 'alert alert-success alert-floating col-xs-3 disabled'],
        ],
        TbAlert::TYPE_WARNING => [
          'htmlOptions' => ['class' => 'alert alert-warning alert-floating col-xs-3 disabled'],
        ],
        TbAlert::TYPE_INFO => [
          'htmlOptions' => ['class' => 'alert alert-info alert-floating col-xs-3 disabled'],
        ],
        TbAlert::TYPE_ERROR => [
          'htmlOptions' => ['class' => 'alert alert-danger alert-floating col-xs-3 disabled'],
        ],
        TbAlert::TYPE_DANGER => [
          'htmlOptions' => ['class' => 'alert alert-danger alert-floating col-xs-3 disabled'],
        ],
        'closeText' => '<button type="button" class="close" data-dismiss="alert">×</button>'
      ],
    ]);
    echo CHtml::closeTag('div');
  }


  private function setAlert($message, $type)
  {
    Yii::app()->user->setFlash($type, $message);
  }
}