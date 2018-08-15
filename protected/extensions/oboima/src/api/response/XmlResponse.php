<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace oboima\api\response;

use XMLWriter;

class XmlResponse extends AbstractResponse implements IResponse
{
  const UTF8 = 'utf-8';

  public function build()
  {
    $xmlWriter = new XMLWriter();
    $xmlWriter->openMemory();
    $xmlWriter->startDocument('1.0', self::UTF8);
    $xmlWriter->startElement('response');
    $xmlWriter->writeAttribute('status', $this->status);
    $xmlWriter->writeAttribute('message', $this->message);
    foreach($this->attributes as $attributeName => $value)
      $xmlWriter->writeAttribute($attributeName, $value);
    $xmlWriter->endElement();
    return $xmlWriter->outputMemory(true);
  }

  public function render()
  {
    $xml = $this->build();

    header('Content-Type: application/xml; charset='.self::UTF8);
    header('Content-Length: ' . strlen($xml));

    echo $xml;
  }
}