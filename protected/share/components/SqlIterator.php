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
    $count = $this->getCount($table, $criteria);
    $command = Yii::app()->db->commandBuilder->createFindCommand($table, $criteria);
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
      if( isset($this->primaryKey) )
        $this->keys[$item[$this->primaryKey]] = $item[$this->primaryKey];
      else
        $this->keys[] = $item[$this->primaryKey];
    }
  }

  /**
   * commandBuilder->createCountCommand не правильно считает, если включен distinct и есть множетыенные привязки
   *
   * @param string $table
   * @param CDbCriteria $criteria
   *
   * @return mixed
   */
  private function getCount($table, CDbCriteria $criteria)
  {
    $command = Yii::app()->db->commandBuilder->createCountCommand($table, $criteria);

    if( !$criteria->distinct )
      return $command->queryScalar();

    $query = $command->getText();
    $count = array('COUNT(');
    if( $criteria->distinct )
      $count[] = 'DISTINCT';

    $selectElements = array();
    $select = !is_array($criteria->select) ? array($criteria->select) : $criteria->select;
    foreach($select as $element)
      $selectElements[] = $element;

    $count[] = implode(', ', $selectElements);
    $count[] = ') ';

    $newQuery = preg_replace('/COUNT\([^\(\)]+\)/', implode(' ', $count), $query);
    $command = Yii::app()->db->commandBuilder->createSqlCommand($newQuery, $criteria->params);

    return $command->queryScalar();
  }

  /**
   * @return array
   */
  final protected function getKeys()
  {
    return $this->keys;
  }
}