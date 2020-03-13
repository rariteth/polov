<?php
namespace argilla\ext\retailCrm\components;

use argilla\core\buffer\Buffer;

class SmartBuffer extends Buffer
{
  public function getData()
  {
    return $this->data;
  }
}