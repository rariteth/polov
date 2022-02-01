<?php
/**
 * Created by ostashev@shogo.ru (18.07.2018 16:28)
 */

namespace argilla\catalog\yml\entity;


use argilla\catalog\yml\entity\assignment\Assignments;

class Product
{
  /** @var int */
  public $id;

  /** @var string */
  public $syncId;

  /** @var string */
  public $articul;

  /** @var string */
  public $url;

  /** @var string */
  public $name;

  /** @var  string */
  public $nameAlternative;

  /** @var  string */
  public $notice;

  /** @var  string */
  public $content;

  /** @var integer */
  public $position;

  /** @var boolean */
  public $visible;

  /** @var integer */
  public $dump;
  
  /** @var float */
  public $weight;
  
  /** @var string */
  public $dimensions;
  
  /** @var integer */
  public $count;
  
  /** @var Price */
  public $price;

  /** @var Price */
  public $priceOld;

  /** @var Assignments */
  public $assignments;

  /** @var ProductImage[] */
  public $images;

  /** @var Recommend[] */
  public $recommends = [];
  
  public $params = [];
  
  public $value_in_pack = 1;

  public function getFullName()
  {
    $name = sprintf('%s %s %s %s',
      $this->assignments->partition->name ?? null,
      $this->assignments->category->name ?? null,
      $this->assignments->collection->name ?? null,
      $this->articul
    );

    return preg_replace('/(\s){2,}/', ' ', $name);
  }

  public function isAvailable()
  {
    return $this->visible === true && $this->dump === 1;
  }

  /**
   * @param string $type
   * @return ProductImage | null
   */
  public function getImage($type = 'main')
  {
    if( !is_array($this->images) || empty($this->images) )
      return null;

    $filtered = array_filter($this->images, function (ProductImage $image) use ($type) {
      return $type === $image->type;
    });

    return empty($filtered) ? null : array_shift($filtered);
  }

  public function getYmlCategoryId()
  {
    return $this->assignments->getYmlCategoryId();
  }

  public function getMarketCategory()
  {
    $category = $this->assignments->partition->marketCategory ?? null;
    return empty($category) ? null : $category;
  }
}