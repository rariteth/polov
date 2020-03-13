<?php
/**
 * Class ColorByModelBehavior
 * @property Product $owner
 */
class ColorByModelBehavior extends SActiveRecordBehavior
{
  private $colors;

  public function getColors()
  {
    if( empty($this->owner->model) )
      return [];

    if( is_null($this->colors) )
    {
      $this->colors = [];

      $criteria = new CDbCriteria();
      $criteria->compare('t.model', $this->owner->model);
      $criteria->compare('t.visible', 1);
      ProductAssignment::model()->addAssignmentCondition($criteria);

      $colors = Product::model()->findAll($criteria);
      if( $colors )
      {
        /**
         * @var Product $product
         */
        foreach($colors as $product)
        {
          if( $parameter = $product->getParameterByKey('color') )
          {
            $this->colors[] = [
              'productId' => $product->id,
              'variantId' => $parameter->variant->id,
              'label' => $parameter->value,
              'url' => $product->getUrl(),
              'color' => $parameter->variant->notice,
              'active' => $product->id == $this->owner->id
            ];
          }
        }
      }
    }

    return $this->colors;
  }
}