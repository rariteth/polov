<?php
class RegionModule extends BModule
{
  public $defaultController = 'BAvailableRegion';

  public $name = 'Регионы';

  protected function getExtraDirectoriesToImport()
  {
    return array(
      'backend.modules.product.models.*'
    );
  }
}