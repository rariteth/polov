<?php

namespace site\traits;

use backend\modules\product\modules\feature\frontend\FeaturesTrait;
use PriceHelper;
use SiteHelper;

trait ProductIcons
{
  use \backend\modules\product\modules\feature\frontend\FeaturesTrait;
  
  public function getIcons($limit = null)
  {
    $icons = $this->getBaseIcons();
    
    if( $features = $this->getFeatures() )
    {
      $featureIcons = array_map(function (\Feature $feature) {
        
        return [
          'class' => 'item hint-anchor',
          'style' => 'background-image: url('.$feature->image.') !important',
          'hint' => $feature->notice ? ['header' => $feature->name, 'text' => $feature->notice] : null
        ];
      }, $features);
      
      //костыль для связки подарков в товарах и подарков особенностей #74795
      if( isset($icons['gift']) && isset($featureIcons[\Feature::GIFT_ID]) )
        $icons['gift'] = $featureIcons[\Feature::GIFT_ID];
      unset($featureIcons[\Feature::GIFT_ID]);
      //костыль для связки подарков в товарах и подарков особенностей #74795
      
      $icons = array_merge($icons, $featureIcons);
    }
    
    if( $limit )
      $icons = array_slice($icons, 0, $limit);
    
    return $icons;
  }
  
  protected function getBaseIcons(): array
  {
    $icons = [];
    
    if( $this->hasGift() )
      $icons['gift'] = ['class' => 'item item--gift'];
    
    if( PriceHelper::isNotEmpty($this->getPriceOld()) )
    {
      if( $discount = PriceHelper::getEconomyPercent($this->getPriceOld(), $this->getPrice()) )
      {
        $icons['discount'] = [
          'class' => 'item item--discount '.SiteHelper::getDiscountColorClass($discount),
          'text' => '-'.$discount.'%'
        ];
      }
    }
    
    if( $this->novelty )
      $icons['new'] = ['class' => 'item item--new'];
    
    if( $this->recommendable )
      $icons['recommended'] = ['class' => 'item item--recommended'];
    
    if( $this->spec )
      $icons['leader'] = ['class' => 'item item--leader'];
    
    return $icons;
  }
}