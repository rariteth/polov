<?php

namespace argilla\modules\productExportImport\components\data;

use argilla\modules\productExportImport\entity\HeaderItem;

class Error
{
  protected $message;

  protected $rowIndex;

  protected $headerItem;

  public function __construct($message)
  {
    $this->message = $message;
  }

  /**
   * @return mixed
   */
  public function getMessage()
  {
    return $this->message;
  }

  /**
   * @param mixed $message
   *
   * @return Error
   */
  public function setMessage($message)
  {
    $this->message = $message;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getRowIndex()
  {
    return $this->rowIndex;
  }

  /**
   * @param mixed $rowIndex
   *
   * @return Error
   */
  public function setRowIndex($rowIndex)
  {
    $this->rowIndex = $rowIndex;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getHeaderItem()
  {
    return $this->headerItem;
  }

  /**
   * @param mixed $headerItem
   *
   * @return Error
   */
  public function setHeaderItem(HeaderItem $headerItem)
  {
    $this->headerItem = $headerItem;

    return $this;
  }
}