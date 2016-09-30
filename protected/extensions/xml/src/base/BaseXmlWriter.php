<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 * Класс предоствляющий расширенные возможности по записи xml над
 * стандартным XmlWriter
 *
 * @method openUri ($uri)
 * @method openMemory ()
 * @method setIndent ($indent)
 * @method setIndentString ($indentString)
 * @method startComment ()
 * @method endComment ()
 * @method startAttribute ($name)
 * @method endAttribute ()
 * @method startAttributeNs ($prefix, $name, $uri)
 * @method writeAttributeNs ($prefix, $name, $uri, $content)
 * @method startElement ($name)
 * @method endElement ()
 * @method fullEndElement ()
 * @method startElementNs ($prefix, $name, $uri)
 * @method writeElementNs ($prefix, $name, $uri, $content = null)
 * @method startPi ($target)
 * @method endPi ()
 * @method writePi ($target, $content)
 * @method startCdata ()
 * @method endCdata ()
 * @method writeCdata ($content)
 * @method text ($content)
 * @method writeRaw ($content)
 * @method startDocument ($version = 1.0, $encoding = null, $standalone = null)
 * @method endDocument ()
 * @method writeComment ($content)
 * @method startDtd ($qualifiedName, $publicId = null, $systemId = null)
 * @method endDtd ()
 * @method writeDtd ($name, $publicId = null, $systemId = null, $subset = null)
 * @method startDtdElement ($qualifiedName)
 * @method outputMemory ($flush = true)
 * @method flush ($empty = true)
 */
class BaseXmlWriter implements IXmlWriter
{
  /** @var XMLWriter  */
  protected $writer;

  /**
   * BaseXmlWriter constructor.
   */
  public function __construct(XMLWriter $writer)
  {
    $this->writer = $writer;
  }

  public function __call($method, $args)
  {
    return call_user_func_array([$this->writer, $method], $args);
  }

  public function __get($property)
  {
    return $this->writer->{$property};
  }

  public function writeAttribute($name, $value)
  {
    $this->writer->writeAttribute($name, $value);
  }

  public function writeAttributes(array $attributes)
  {
    foreach($attributes as $name => $value)
      $this->writeAttribute($name, $value);
  }


  public function writeElement($name, $value = null, $attributes = [])
  {
    $this->writer->startElement($name);
    $this->writeAttributes($attributes);

    if($value instanceof IXmlElement) {
      $this->writeXmlElement($value);
    } elseif(is_array($value)) {
      if($this->isNestedElements($value))
        $this->writeElements($value);
      else
      $this->writeArrayElement($value);
    } elseif($value !== null) {
      $this->writer->writeRaw($value);
    }
    $this->writer->endElement();
  }


  public function writeXmlElement(IXmlElement $element)
  {
    $this->writeElement($element->getName(), $element->getValue(), $element->getAttributes());
  }

  public function writeArrayElement(array $element)
  {
    $name = $element['name'];
    $value = empty($element['value']) ? null : $element['value'];
    $attributes = empty($element['attributes']) ? [] : $element['attributes'];
    $this->writeElement($name, $value, $attributes);
  }

  public function writeElements($elements)
  {
    foreach($elements as $element)
    {
      if($element instanceof IXmlElement)
        $this->writeXmlElement($element);
      else
        $this->writeArrayElement($element);
    }
  }

  public function getWriter()
  {
    return $this->writer;
  }

  protected function isNestedElements($arr)
  {
    if(!is_array($arr))
      return false;
    $element = array_shift($arr);
    return $element instanceof IXmlElement || (is_array($element) && isset($element['name']));
  }
}