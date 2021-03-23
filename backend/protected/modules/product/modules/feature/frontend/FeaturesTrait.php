<?php
namespace backend\modules\product\modules\feature\frontend;

use backend\modules\product\modules\feature\components\FeatureService;
use Feature;

trait FeaturesTrait
{
  protected $features;

  /**
   * @return Feature[]
   */
  public function getFeatures()
  {
    return $this->features;
  }

  public function setFeatures(array $features)
  {
    uasort($features, \SortingHelper::sortByPosition());
    $this->features = $features;
  }

  /**
   * Метод заполняет особенности для одного продукта, можно использовать в PrdouctConptoller actionOne
   */
  public function setFeatureForMy()
  {
    $fs = new FeatureService();
    $fs->setFeatureForArray([$this]);
  }
}