<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * Загрузчик классов
 */
class XmlLoader
{
  private static $imports = [
    'ext.xml.src.*',
    'ext.xml.src.base.*',
    'ext.xml.src.commands.*',
    'ext.xml.src.contracts.*',
    'ext.xml.src.providers.*',
  ];

  public static function load($imports = null)
  {
    $imports = $imports === null ? static::$imports : $imports;
    array_walk($imports, function($alias){ Yii::import($alias);} );
  }
}