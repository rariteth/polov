<?php


namespace argilla\catalog\yml\builder;


use XMLWriter;

class YmlCategoryBuilder extends \CComponent
{
  /** @var XMLWriter */
  public $xml;

  /*
  public function __construct(XMLWriter $xml)
  {
    $this->xml = $xml;
  }
  */

  public function writeCategory($id, $name, $parentId = null)
  {
    $this->xml->startElement('category');
    $this->xml->writeAttribute('id', $id);
    if ($parentId !== null)
      $this->xml->writeAttribute('parentId', $parentId);
    $this->xml->writeRaw($name);
    $this->xml->endElement();
    return $this;
  }
}