<?php
namespace argilla\modules\merlion\components\pageLoader;

use argilla\modules\merlion\components\pageLoader\abstracts\MerlionAbstractPageLoaderSource;

class ImagePageLoaderSource extends MerlionAbstractPageLoaderSource
{
  public function loadPage($page): array
  {
    if( !($criteria = $this->getPageCriteria($page)) )
      return [];

    return $this->api->getImages($criteria, null, null);
  }
}