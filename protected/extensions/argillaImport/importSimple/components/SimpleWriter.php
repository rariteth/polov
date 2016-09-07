 <?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.writer.*');
Yii::import('frontend.share.exception.*');
Yii::import('frontend.share.components.*');

 /**
  * Class SimpleWriter
  * @property SimpleWriterConfig $config
  */
class SimpleWriter extends AbstractWriter
{
  /**
   * @var ManyRecordInserter
   */
  protected $insertor;

  public function init()
  {
    $this->insertor = new ManyRecordInserter($this->config->getTable(), $this->config->getInsertChunkSize(), ManyRecordInserter::REPLACE_INTO_MODE);
  }

  protected function prepareData(array $data)
  {
    return $data;
  }

  protected function writeItem(array $itemData)
  {
    $this->saveAssociation($itemData);
  }

  protected function saveAssociation($itemData)
  {
    $this->insertor->addAttributes($itemData);
    $this->insertor->save();
  }

  public function report()
  {
    $this->insertor->save(true);
  }
}