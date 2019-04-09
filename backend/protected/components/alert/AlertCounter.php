<?php
namespace backend\components\alert;

class AlertCounter
{
  public $count = 0;

  public $class = '';

  public function html()
  {
    if( empty($this->count) )
      return '<span id="'.AlertDashboardWidget::ID.'" class="label"></span>';

    return '<span id="'.AlertDashboardWidget::ID.'" class="label '.$this->class.'">'.$this->count.'</span>';
  }
}