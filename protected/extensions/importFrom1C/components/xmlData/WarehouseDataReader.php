<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.xmlData.AbstractDataReader');

class WarehouseDataReader extends AbstractDataReader
{
  /**
   * @var ManyRecordInserter $warehouseInsertor
   */
  protected $warehouseInsertor;

  public function init()
  {
    $this->warehouseInsertor = $this->dbManager->createTmpWarehouseInsertor();
  }

  /**
   * @param FilterXmlReader $reader
   */
  public function readingWarehouse($reader)
  {
    $items = $reader->extract(array(
      'version' => 'НомерВерсии',
      'delete' => 'ПометкаУдаления',
      'name' => 'Наименование',
      'id' => 'Ид',
    ));
    $reader->nextAndFixPath();

    $this->warehouseInsertor->addAttributes($items);
    $this->warehouseInsertor->save();
  }

  public function finish()
  {
    $this->warehouseInsertor->save(true);
  }
}