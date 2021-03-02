<?php

namespace argilla\modules\productExportImport\components\data;

use argilla\modules\productExportImport\entity\HeaderItem;

class Cell
{
  protected $valueRaw;

  protected $formattedValue;

  protected $headerItem;

  protected $validate = null;

  protected $fatalError = false;

  /**
   * Cell constructor.
   *
   * @param $valueRaw
   * @param HeaderItem $headerItem
   */
  public function __construct($valueRaw, HeaderItem $headerItem)
  {
    $this->valueRaw = $valueRaw;
    $this->headerItem = $headerItem;
  }

  /**
   * @return HeaderItem
   */
  public function getHeaderItem(): HeaderItem
  {
    return $this->headerItem;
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

  public function __toString()
  {
    return $this->getFormattedValue();
  }

  public function invalid($message, $fatal = false)
  {
    $this->validate = $message;
    $this->fatalError = $fatal;
  }
}