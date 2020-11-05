<?php

namespace argilla\modules\merlion\components\pageLoader\abstracts;

abstract class AbstractPageLoaderSource
{
  protected $pageSize;

  public function setPageSize($pageSize): void
  {
    $this->pageSize = $pageSize;
  }

  public function getPageSize()
  {
    return $this->pageSize;
  }

  abstract public function loadPage($page): array;
}