<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\filter\components\elements\url;

use argilla\filter\components\elements\items\url\FilterElementItemUrlParameter;
use ProductParameterVariant;

class FilterElementUrlParameter extends FilterElementUrl
{
  public $itemClass = 'argilla\\filter\\components\\elements\\items\\url\\FilterElementItemUrlParameter';
  
  /**
   * @var ProductParameterVariant[]
   */
  protected $variants;
  
  /**
   * @param ProductParameterVariant[] $variants
   */
  public function setVariants($variants = [])
  {
    $this->variants = [];
    $this->itemLabels = [];
    
    foreach($variants as $variant)
    {
      $this->variants[$variant['id']] = $variant;
      $this->itemLabels[$variant['id']] = $variant['name'];
    }
  }
  
  /**
   * @param $itemId
   * @param int $amount
   *
   * @return FilterElementItemUrlParameter
   */
  protected function createItem($itemId, $amount = 0)
  {
    $item = new $this->itemClass;
    $item->id = $itemId;
    $item->setParent($this);
    $item->setAmount($amount);
    
    $variant = $this->variants[$itemId];
    $item->setPopularPosition($variant['position']);
    $item->notice = $variant['notice'];
    $item->image = $this->getImage($variant);
    $item->setHint($variant['hint']);
    
    return $item;
  }
  
  protected function getImage($variant)
  {
    $image = !empty($variant['image']) && file_exists(\Yii::app()->getBasePath().'/../'.ProductParameterVariant::BASE_UPLOAD_PATH.$variant['image']) ? ProductParameterVariant::BASE_UPLOAD_PATH.$variant['image'] : ProductParameterVariant::DEFAULT_IMG;
    
    return $image;
  }
  
}