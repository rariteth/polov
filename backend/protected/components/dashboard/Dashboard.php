<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2019 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace backend\dashboard;

class Dashboard
{
  /** @var array IDashboardWidget */
  protected $widgets = [];

  public function addWidget(IDashboardWidget $widget)
  {
    $this->widgets[] = $widget;
  }

  /**
   * @return IDashboardWidget[]
   */
  public function getWidgets()
  {
    return array_filter($this->widgets, function (IDashboardWidget $widget){
      return $widget->isVisible();
    }) ;
  }
}