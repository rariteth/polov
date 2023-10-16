<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.SqlDataProviderFactory');

class SqlIterator extends CDataProviderIterator
{
  public $primaryKey = 'id';

  public $customData = [];

  private $keys = array();

  public function __construct(CDbCriteria $criteria, $table, $chunkSize, CDbConnection $dbConnection = null, $count = null)
  {
    $dataProviderFactory = new SqlDataProviderFactory($dbConnection);

    parent::__construct($dataProviderFactory->create($table, $criteria, [], $count), $chunkSize);
  }

  public function onFetchData($event = null)
  {
  }

  /**
   * Обойти все элементы, работы с порциями данных через событие onFetchData
   */
  public function walk()
  {
    foreach($this as $item)
    {
    }
  }

  protected function fetchData(array $data)
  {
    $this->setKeys($data);
    $this->raiseEvent('onFetchData', new CEvent($this, ['keys' => $this->keys]));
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

    if( is_null($this->primaryKey) )
      return;

    foreach($data as $item)
    {
      if( isset($this->primaryKey) )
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