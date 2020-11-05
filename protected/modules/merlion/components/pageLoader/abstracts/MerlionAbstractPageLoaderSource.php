<?php
namespace argilla\modules\merlion\components\pageLoader\abstracts;

use argilla\modules\merlion\components\MerlionApiFactory;

abstract class MerlionAbstractPageLoaderSource extends AbstractPageLoaderSource
{
  protected $api;

  protected $criteria;

  public function __construct()
  {
    $this->api = MerlionApiFactory::create();
  }

  public function setCriteria($criteria)
  {
    $this->criteria = $criteria;

    return $this;
  }

  protected function getPageCriteria($page)
  {
    $chunksList = array_chunk($this->criteria, $this->getPageSize());

    return isset($chunksList[$page-1]) ? $chunksList[$page-1] : null;
  }
}