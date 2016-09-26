<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

interface IXmlWriter
{
  /**
   * @param $name
   * @param $value
   * @return mixed
   */
  public function writeAttribute($name, $value);

  /**
   * @param array $attributes
   * @return mixed
   */
  public function writeAttributes(array $attributes);

  /**
   * @param $element
   * @param $content
   * @param $attributes
   * @return mixed
   */
  public function writeElement($element, $content, $attributes);
}