<?php

namespace argilla\filter\components;

use League\Event\AbstractEvent;

class FilterAfterApplyEvent extends AbstractEvent
{
  private $criteria;

  public function __construct(\CDbCriteria $criteria)
  {
    $this->criteria = $criteria;
  }

  /**
   * @return \CDbCriteria
   */
  public function getCriteria(): \CDbCriteria
  {
    return $this->criteria;
  }
}