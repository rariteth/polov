<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace oboima\api\import;

use XMLWriter;

class Response
{
  const UTF8 = 'utf-8';

  const STATUS_ERROR = 'error';

  const STATUS_SUCCESS = 'success';

  private $status = 'error';

  private $message = '';

  private $attributes = [];

  public function success($message = '')
  {
    $this->message = $message;
    $this->status = self::STATUS_SUCCESS;
  }

  public function error($message = '')
  {
    $this->message = $message;
    $this->status = self::STATUS_ERROR;
  }

  public function addAttribute($name, $value)
  {
    $this->attributes[$name] = $value;
  }

  public function buildXML()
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
    $xml = $this->buildXML();

    header('Content-Type: application/xml; charset='.self::UTF8);
    header('Content-Length: ' . strlen($xml));

    echo $xml;
  }
}