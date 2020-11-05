<?php

namespace argilla\modules\merlion\components\pageLoader;

use argilla\modules\merlion\components\pageLoader\abstracts\AbstractPageLoaderSource;

class PageLoader
{
  private $pageLoaderSource;

  public function __construct(AbstractPageLoaderSource $pageLoaderSource)
  {
    $this->pageLoaderSource = $pageLoaderSource;
  }

  public function getIterator(): \Iterator
  {
    $page = 1;

    while(1) {

      $data = $this->pageLoaderSource->loadPage($page);

      foreach($data as $datum)
        yield $datum;

      if( empty($data) || count($data) < $this->pageLoaderSource->getPageSize() )
      {
        break;
      }

      $page++;
    }
  }
}