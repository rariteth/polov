<?php

namespace argilla\modules\merlion\components\pageLoader;

use argilla\modules\merlion\components\pageLoader\abstracts\AbstractPageLoaderSource;

class PageLoaderWithCallback
{
  private $pageLoaderSource;

  private $callback;

  public function __construct(AbstractPageLoaderSource $pageLoaderSource)
  {
    $this->pageLoaderSource = $pageLoaderSource;
  }

  public function setCallback(callable $callback): void
  {
    $this->callback = $callback;
  }

  public function run()
  {
    $page = 1;

    while(1) {

      $data = $this->pageLoaderSource->loadPage($page);

      call_user_func($this->callback, $data);

      if( empty($data) ) // количество изображение может быть меньше чем число id продуктов в запросе (для изображений нельзы прирывать пэиджинацию по условыю выбор count($data) < $this->pageLoaderSource->getPageSize())
      {
        break;
      }

      $page++;
    }
  }
}