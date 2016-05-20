<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class SqlIterator extends CDataProviderIterator
{
  public $primaryKey = 'id';

  private $keys = array();

  public function __construct(CDbCriteria $criteria, $table, $chunkSize)
  {
    $command = Yii::app()->db->commandBuilder->createFindCommand($table, $criteria);
    $count = Yii::app()->db->commandBuilder->createCountCommand($table, $criteria)->queryScalar();

    $dataProvider = new CSqlDataProvider($command, array('params' => $criteria->params, 'totalItemCount' => $count));

    parent::__construct($dataProvider, $chunkSize);
  }

  public function onFetchData($event = null)
  {
  }

  protected function fetchData(array $data)
  {
    $this->setKeys($data);
    $this->raiseEvent('onFetchData', new CEvent(array('keys' => $this->keys)));
  }

  protected function loadPage()
  {
    $data = parent::loadPage();
    $this->fetchData($data);

    return $data;
  }

  /**
   * @param array $data
   */
  private function setKeys($data)
  {
    $this->keys = array();

    foreach($data as $item)
    {
      $this->keys[$item[$this->primaryKey]] = $item[$this->primaryKey];
    }
  }

  /**
   * @return array
   */
  final protected function getKeys()
  {
    return $this->keys;
  }
}