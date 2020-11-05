<?php

namespace argilla\modules\merlion\components\import;

abstract class AbstractImport
{
  protected $categoryIdList;

  protected $productIdList;

  public function setCategoryIdList(array $categoryIdList)
  {
    $this->categoryIdList = $categoryIdList;
  }

  /**
   * @param mixed $productIdList
   *
   * @return AbstractImport
   */
  public function setProductIdList($productIdList)
  {
    $this->productIdList = $productIdList;

    return $this;
  }

  abstract public function run();
}