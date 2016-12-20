<?php
class FilterModule extends BModule
{
  public $enabled = true;

  public $defaultController = 'BFilter';

  public $name = 'Фильтр';

  protected function getExtraDirectoriesToImport()
  {
    return [
      'backend.modules.filter.components.*',
      'backend.modules.product.models.*',
      'backend.modules.banner.models.BPromoCode',
      'backend.modules.order.models.delivery.BOrderDeliveryTypeItem'
    ];
  }
}