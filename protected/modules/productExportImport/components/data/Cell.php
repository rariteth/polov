<?php

namespace argilla\modules\productExportImport\components\data;

class Cell
{
  public $valueRaw;

  public $formattedValue;

  public $headerConfig;

  /**
   * Cell constructor.
   *
   * @param $valueRaw
   * @param $headerConfig
   */
  public function __construct($valueRaw)
  {
    $this->valueRaw = $valueRaw;
  }

  /**
   * @return mixed
   */
  public function getValueRaw()
  {
    return $this->valueRaw;
  }

  /**
   * @return mixed
   */
  public function getFormattedValue()
  {
    return $this->formattedValue;
  }

  /**
   * @param mixed $formattedValue
   *
   * @return Cell
   */
  public function setFormattedValue($formattedValue)
  {
    $this->formattedValue = $formattedValue;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getHeaderConfig()
  {
    return $this->headerConfig;
  }

  public function __toString()
  {
    return $this->getFormattedValue();
  }
}