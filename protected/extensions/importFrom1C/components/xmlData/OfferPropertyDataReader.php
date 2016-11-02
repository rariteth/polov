<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.xmlData.PropertyDataReader');

class OfferPropertyDataReader extends PropertyDataReader
{
  /**
   * @param FilterXmlReader $reader
   */
  public function readingParentSection($reader)
  {
    $items = $reader->extract(array(
      'id' => 'Ид',
      'name' => 'Наименование',
      'partitionId' => 'ИдКаталога',
      'classId' => 'ИдКлассификатора'
    ));

    $this->partitionId = $items['id'];
  }
}