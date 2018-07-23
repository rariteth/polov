<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.models.product.components.RelatedProductManager');
class RelatedProductData
{
  protected $companions;

  protected $product;

  protected $relatedProductManager;

  public function __construct(Product $product)
  {
    $this->product = $product;
  }

  /**
   * @return \argilla\order\domains\Product[]
   */
  public function getCompanions()
  {
    if( is_null($this->companions) )
    {
      $this->companions = [];
      $this->getRelatedProductManager()->setCompanionsByProducts([$this->product]);
    }

    return $this->companions;
  }

  public function setCompanions($companions)
  {
    $this->companions = $companions;
  }

  /**
   * @return RelatedProductManager
   */
  private function getRelatedProductManager()
  {
    if( is_null($this->relatedProductManager) )
    {
      $this->relatedProductManager = new RelatedProductManager();
    }

    return $this->relatedProductManager;
  }
}