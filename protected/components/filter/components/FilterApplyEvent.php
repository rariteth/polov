<?php

namespace argilla\filter\components;

use League\Event\AbstractEvent;

class FilterApplyEvent extends AbstractEvent
{
  private $criteria;

  public function __construct(\CDbCriteria $actionCriteria)
  {
    $this->criteria = $actionCriteria;
  }

  /**
   * @return \CDbCriteria
   */
  public function getCriteria(): \CDbCriteria
  {
    return $this->criteria;
  }
}