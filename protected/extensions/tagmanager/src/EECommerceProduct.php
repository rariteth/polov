<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * Enhanced Ecommerce product view model
 * 
 */

namespace argilla\ext\tagmanager;

class EECommerceProduct implements \JsonSerializable
{
  /** @var  string Название товара */
  public $name;

  /** @var  integer идентификатор (SKU) товара */
  public $id;

  /** @var  integer цена товара */
  public $price;

  /** @var  string
   * Категория, к которой принадлежит товар (Раздел | ProductSection)
   */
  public $category;

  /**
   * @var string
   * Список, где был показан товар ("Хиты продаж", "Аналоги")
   */
  public $list;

  public static function create(array $properties = [])
  {
    $instance = new self();
    foreach ($properties as $property => $value) {
      if (property_exists($instance, $property)) {
        $instance->{$property} = $value;
      }
    }
    return $instance;
  }

  public function jsonSerialize()
  {
    $data = [
      'name' => $this->name,
      'id' => $this->id,
      'price' => $this->price,
      'category' => $this->category,
      'list' => $this->list,
    ];
    return array_filter($data, function($value) {
      return empty($value) !== true;
    });
  }
}