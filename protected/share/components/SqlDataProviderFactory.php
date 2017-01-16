<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class SqlDataProviderFactory
{
  /**
   * @param string $table
   * @param CDbCriteria $criteria
   * @param array $config
   *
   * @return CSqlDataProvider
   */
  public function create($table, CDbCriteria $criteria, $config = [])
  {
    $count = $this->getCount($table, $criteria);
    $command = Yii::app()->db->commandBuilder->createFindCommand($table, $criteria);

    return new CSqlDataProvider($command, CMap::mergeArray($config, [
      'params' => $criteria->params,
      'totalItemCount' => $count
    ]));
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
}