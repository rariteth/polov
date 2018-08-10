<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace oboima\api\import;

use Yii, RuntimeException, FilterXmlReader;

Yii::import('frontend.extensions.importFrom1C.components.xml.FilterXmlReader');
Yii::import('frontend.extensions.importFrom1C.components.xml.XmlFilter');

abstract class AbstractImportXml
{
  /**
   * @return FilterXmlReader
   */
  protected function createXmlReader()
  {
    $xml = $this->getXml();

    if( empty($xml) )
      throw new RuntimeException('XML данные отсутствуют');

    $reader = new FilterXmlReader();

    if( !$reader->XML($xml, 'windows-1251') )
      throw new RuntimeException('Не могу прочитать XML данные');

    return $reader;
  }

  protected function getXml()
  {
    return $this->prepareXml(\Yii::app()->request->getPost('xml'));
  }

  private function prepareXml($xml)
  {
    $xmlString = mb_convert_encoding($xml, 'windows-1251', 'UTF-8');
    if( (strpos($xmlString, '<message') !== false) && (strpos($xmlString, '</message>') === false) )
    {
      if( preg_match('|detail="(.+)" type="|isU', $xmlString, $arr) )
      {
        $xmlString = str_replace('"/>', '">'.$arr[1].'</message>', $xmlString);
      }
    }

    return $xmlString;
  }
}