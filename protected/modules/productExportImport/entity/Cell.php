<?php

namespace argilla\modules\productExportImport\entity;

use argilla\modules\productExportImport\entity\HeaderItem;

class Cell
{
  protected $valueRaw;

  protected $formattedValue;

  protected $headerItem;

  protected $rowLink;

  /**
   * Cell constructor.
   *
   * @param $valueRaw
   * @param HeaderItem $headerItem
   * @param Row $rowLlink
   */
  public function __construct($valueRaw, HeaderItem $headerItem, Row $rowLlink)
  {
    $this->valueRaw = $valueRaw;
    $this->headerItem = $headerItem;
    $this->rowLink = $rowLlink;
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

  public function error(Error $error)
  {
    $error->setHeaderItem($this->headerItem);
    $this->rowLink->error($error);
  }
}