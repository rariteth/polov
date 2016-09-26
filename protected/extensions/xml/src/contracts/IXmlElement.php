<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
interface IXmlElement
{
  public function getName();

  public function getValue();

  public function getAttributes();
}