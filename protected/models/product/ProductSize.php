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

  private $metreMultiplierList;

  public function __construct()
  {
    $this->fillDictionaries();
  }

  public function setProduct(Product $product)
  {
    $this->product = $product;
  }

  public function exists()
  {
    return !(empty($this->product->length) || empty($this->product->width));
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

  public function getLengthWidthMeter()
  {
    $sizes = [];

    if( $length = $this->getLengthMeter() )
      $sizes[] = $this->getLengthMeter();

    if( $width = $this->getWidthMeter() )
      $sizes[] = $this->getWidthMeter();

    return implode('x', $sizes);
  }

  public function getLengthMeter()
  {
    if( empty($this->product->length) )
      return null;

    return $this->format($this->product->length) * Arr::get($this->metreMultiplierList, $this->product->length_unit, 0);
  }

  public function getWidthMeter()
  {
    if( empty($this->product->width) )
      return null;

    return $this->format($this->product->width) * Arr::get($this->metreMultiplierList, $this->product->width_unit, 0);
  }

  public function getRapportCentimeter()
  {
    if( empty($this->product->rapport) )
      return null;

    return $this->format($this->product->rapport) * Arr::get($this->metreMultiplierList, $this->product->rapport_unit, 0) * 100;
  }

  public function getUnit()
  {
    return Arr::get($this->unitDictionary, $this->product->unit, '');
  }

  private function fillDictionaries()
  {
    $unitDao = new DaoCommon('{{product_unit}}');
    $unitData = $unitDao->getAll();
    array_walk($unitData, function($element) {
      $this->unitDictionary[$element['id']] = $element['name'];
    });

    $sizeDao = new DaoCommon('{{product_size_dictionary}}');
    $sizeData = $sizeDao->getAll();
    array_walk($sizeData, function($element) {
      $this->sizeDictionary[$element['id']] = $element['name'];
      $this->metreMultiplierList[$element['id']] = $element['metre_multiplier'];
    });
  }

  protected function format($string)
  {
    return floatval($string);
  }
}