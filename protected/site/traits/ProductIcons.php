<?php

namespace site\traits;

use backend\modules\product\modules\feature\frontend\FeaturesTrait;use PriceHelper;use SiteHelper;

trait ProductIcons
{
  use \backend\modules\product\modules\feature\frontend\FeaturesTrait;

  public function getIcons($limit = null)
  {
    $icons = $this->getBaseIcons();

    if($features = $this->getFeatures())
    {
      $featureIcons = array_map(function (\Feature $feature) {

        return [
          'class' => 'item hint-anchor',
          'style' => 'background-image: url('.$feature->image.') !important',
          'hint' => $feature->notice ? ['header' => $feature->name, 'text' => $feature->notice] : null
        ];
      }, $features);
      $icons = array_merge($icons, $featureIcons);
    }

    if($limit)
      $icons = array_slice($icons, 0, $limit);

    return $icons;
  }

  protected function getBaseIcons(): array
  {
    $icons = [];

    if( $this->hasGift() )
      $icons[] = ['class' => 'item item--gift'];

    if( PriceHelper::isNotEmpty($this->getPriceOld()) )
    {
      if( $discount = PriceHelper::getEconomyPercent($this->getPriceOld(), $this->getPrice()) ) {
        $icons[] = [
          'class' => 'item item--discount '.SiteHelper::getDiscountColorClass($discount),
          'text' => '-'.$discount.'%'
        ];
      }
    }

    if( $this->novelty)
      $icons[] = ['class' => 'item item--new'];

    if( $this->recommendable)
      $icons[] = ['class' => 'item item--recommended'];

    if( $this->spec)
      $icons[] = ['class' => 'item item--leader'];

    return $icons;
  }
}