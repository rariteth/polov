<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.xmlData.AbstractDataReader');

class UnitDataReader extends AbstractDataReader
{
  public function init()
  {
    // TODO: Implement init() method.
  }

  /**
   * @param FilterXmlReader $reader
   */
  public function readingUnit($reader)
  {
    $data = $reader->extract(array(
      'id' => 'Ид',
      'version' => 'НомерВерсии',
      'delete' => 'ПометкаУдаления',
      'shortName' => 'НаименованиеКраткое',
      'code' => 'Код',
      'fullName' => 'НаименованиеПолное',
      'internationalShortName' => 'МеждународноеСокращение'
    ));
  }

  public function finish()
  {
    // TODO: Implement finish() method.
  }
}