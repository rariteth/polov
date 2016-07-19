<?php
class RegionModule extends BModule
{
  public $defaultController = 'TreeGeoIp';

  public $name = 'Регионы';

  protected function getExtraDirectoriesToImport()
  {
    return array(
      'backend.modules.product.models.*'
    );
  }
}