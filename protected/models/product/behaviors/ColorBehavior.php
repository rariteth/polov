<?php

/**
 * Class ColorBehavior
 * @property Product|CommonAssociationBehavior $owner
 */
class ColorBehavior extends SActiveRecordBehavior
{

  private $colors;

  public function init()
  {
    parent::init();

    if( !$this->owner->asa('commonAssociationBehavior') )
      $this->owner->attachBehavior('commonAssociationBehavior', ['class' => 'backend.modules.product.modules.commonAssociation.frontend.CommonAssociationBehavior']);
  }

  /**
   * @return array
   * @throws CHttpException
   */
  public function getColors()
  {
    if( is_null($this->colors) )
    {
      $this->colors = [];

      $colors = $this->owner->getCommonAssociation('color', true)->getModels();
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