<?php
namespace argilla\core\jsonLd;

use argilla\core\jsonLd\interfaces\JsonLdElementInterface;

class Breadcrumb extends JsonLdElement implements JsonLdElementInterface
{
  protected $requiredProperties = ['item', 'name', 'position'];

  protected $item;

  protected $name;

  protected $position;

  /**
   * @param mixed $item
   *
   * @return Breadcrumb
   */
  public function setItem($item)
  {
    $this->item = $item;

    return $this;
  }

  /**
   * @param mixed $name
   *
   * @return Breadcrumb
   */
  public function setName($name)
  {
    $this->name = $name;

    return $this;
  }

  /**
   * @param mixed $position
   *
   * @return Breadcrumb
   */
  public function setPosition($position)
  {
    $this->position = $position;

    return $this;
  }

  public function getType()
  {
    return 'ListItem';
  }
}