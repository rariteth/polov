<?php
namespace argilla\core\jsonLd;

use argilla\core\jsonLd\interfaces\JsonLdElementInterface;

class BreadcrumbList extends JsonLdElement implements JsonLdElementInterface
{
  protected $requiredProperties = ['itemListElement'];

  protected $itemListElement = [];

  public function addItem(Breadcrumb $breadcrumb)
  {
    $this->itemListElement[] = $breadcrumb;
  }
}