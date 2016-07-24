<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.productUpdate.*');
/**
 * Class BUpdateProductPriceBehavior
 * @property BProduct|BOffer $owner
 */
class BUpdateProductPriceBehavior extends SActiveRecordBehavior
{
  public function afterSave($event)
  {
    $productUpdateManager = new ProductUpdateManager();

    if( $this->owner instanceof BOffer )
      $productId = $this->owner->product_id;
    else if( $this->owner instanceof BProduct )
      $productId = $this->owner->id;

    $productUpdateManager->updateByProductIsList(array($productId));
  }
}