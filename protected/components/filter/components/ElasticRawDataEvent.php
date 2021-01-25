<?php

namespace argilla\filter\components;

use League\Event\AbstractEvent;

class ElasticRawDataEvent extends AbstractEvent
{
  private $data = [];

  public function __construct($data)
  {
    $this->data = $data;
  }

  public function getData()
  {
    return $this->data;
  }
}