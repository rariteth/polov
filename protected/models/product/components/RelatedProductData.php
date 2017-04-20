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
  protected $years;

  protected $volumes;

  protected $product;

  protected $relatedProductManager;

  public function __construct(Product $product)
  {
    $this->product = $product;
  }

  /**
   * @return array
   */
  public function getYears()
  {
    if( is_null($this->years) )
    {
      $this->years = $this->getRelatedProductManager()->getYears($this->product);
    }

    return $this->years;
  }

  /**
   * @return array
   */
  public function getVolumes()
  {
    if( is_null($this->volumes) )
    {
      $this->volumes = [];
      $this->getRelatedProductManager()->setVolumesByProducts([$this->product]);
    }

    return $this->volumes;
  }

  public function setVolumes($volumes)
  {
    $this->volumes = $volumes;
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