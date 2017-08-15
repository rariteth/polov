<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\catalog\dto;

class Product
{
  public $id;

  public $syncId;

  public $articul;

  public $price;

  /** @var  ProductAvailable */
  public $available;

  /** @var ProductContent  */
  public $content;

  /** @var  ProductAssignment */
  public $assignment;

  public function __construct($id, $syncId, $articul, $price, ProductAvailable $available, ProductContent $content, ProductAssignment $assignment)
  {
    $this->id = $id;
    $this->syncId = $syncId;
    $this->articul = $articul;
    $this->price = $price;
    $this->available = $available;
    $this->content = $content;
    $this->assignment = $assignment;
  }
}