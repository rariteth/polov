<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ProductSize
{
  /**
   * @var Product
   */
  private $product;

  private $unitDictionary;

  private $sizeDictionary;

  public function __construct()
  {
    $this->fillDictionaries();
  }

  public function setProduct(Product $product)
  {
    $this->product = $product;
  }

  public function getLengthText()
  {
    if( empty($this->product->length) )
      return null;

    $text = [$this->format($this->product->length)];

    if( $sizeUnit = Arr::get($this->sizeDictionary, $this->product->length_unit, '') )
      $text[] = $sizeUnit;

    return implode(' ', $text);
  }

  public function getWidthText()
  {
    if( empty($this->product->width) )
      return null;

    $text = [$this->format($this->product->width)];

    if( $sizeUnit = Arr::get($this->sizeDictionary, $this->product->width_unit, '') )
      $text[] = $sizeUnit;

    return implode(' ', $text);
  }

  public function getRapportText()
  {
    if( empty($this->product->rapport) )
      return null;

    $text = [$this->format($this->product->rapport)];

    if( $sizeUnit = Arr::get($this->sizeDictionary, $this->product->rapport_unit, '') )
      $text[] = $sizeUnit;

    return implode(' ', $text);
  }

  private function fillDictionaries()
  {
    /*    $unitDao = new DaoCommon('{{product_unit}}');
    $unitData = $unitDao->getAll();
    array_walk($unitData, function($element) {
      $this->unitDictionary[$element['id']] = $element['name'];
    });*/
    $sizeDao = new DaoCommon('{{product_size_dictionary}}');
    $sizeData = $sizeDao->getAll();
    array_walk($sizeData, function($element) {
      $this->sizeDictionary[$element['id']] = $element['name'];
    });
  }

  protected function format($string)
  {
    return $string;
  }
}