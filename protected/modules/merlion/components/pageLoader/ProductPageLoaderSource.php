<?php

namespace argilla\modules\merlion\components\pageLoader;

use argilla\modules\merlion\components\pageLoader\abstracts\MerlionAbstractPageLoaderSource;

class ProductPageLoaderSource extends MerlionAbstractPageLoaderSource
{
  public function loadPage($page): array
  {
    return $this->api->getProducts($this->criteria, $page, $this->getPageSize());
  }
}