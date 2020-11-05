<?php
namespace argilla\modules\merlion\components\pageLoader;

use argilla\modules\merlion\components\pageLoader\abstracts\MerlionAbstractPageLoaderSource;

class PropertyPageLoaderSource extends MerlionAbstractPageLoaderSource
{
  protected $parametersPageSize = null;

  /**
   * @return int
   */
  public function getParametersPageSize(): ?int
  {
    return $this->parametersPageSize;
  }

  /**
   * @param int|null $parametersPageSize
   *
   * @return PropertyPageLoaderSource
   */
  public function setParametersPageSize(?int $parametersPageSize): PropertyPageLoaderSource
  {
    $this->parametersPageSize = $parametersPageSize;

    return $this;
  }

  public function loadPage($page): array
  {
    if( !($criteria = $this->getPageCriteria($page)) )
      return [];

    return $this->api->getProperties($criteria, null, $this->getParametersPageSize()); // вместо  $this->getPageSize() null
  }
}