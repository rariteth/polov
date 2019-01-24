<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2019 Shogo
 * @license http://argilla.ru/LICENSE
 */
class AssignmentStorage
{
  /** @var array  */
  protected $storage;

  /** @var array */
  protected $chain;

  /** @var array  */
  protected $indexList;

  public function __construct($chain)
  {
    $this->chain = $chain;
    $this->storage = [];
    $this->indexList = [];
  }

  public function add(array $assignment)
  {
    $index = $this->createIndex($assignment);
    $notChainIndex = $this->notChainIndex($assignment);
    if( $this->isCanAdd($index, $notChainIndex) )
      $this->attach($index, $assignment, $notChainIndex);
  }

  public function getAll()
  {
    return $this->storage;
  }

  protected function createIndex(array $assignment)
  {
    $index = [];
    foreach($this->chain as $item)
    {
      $field = AssignmentHelper::typeToField($item);
      if( !empty($assignment[$field]) )
        $index[$item] = $assignment[$field];
    }



    return $index;
  }

  protected function isCanAdd($index, $notChainIndex)
  {
    if( empty($this->indexList) )
      return true;

    if( !empty($index) )
    {
      $indexString = key($index).array_shift($index).$notChainIndex;

      foreach($index as $key => $value)
      {
        $indexString .= '_'.$key.$value.$notChainIndex;
      }

      if( isset($this->indexList[$indexString]) )
        return false;
    }

    return true;
  }

  protected function attach($index, $assignment, $notChainIndex)
  {
    if( !empty($index) )
    {
      $indexString = key($index).array_shift($index).$notChainIndex;
      $this->indexList[$indexString] = 1;

      foreach($index as $key => $value)
      {
        $indexString .= '_'.$key.$value.$notChainIndex;
        $this->indexList[$indexString] = 1;
      }
    }

    $this->storage[] = $assignment;
  }

  protected function notChainIndex($assignment)
  {
    $index = [];
    foreach($assignment as $item => $value)
    {
      $type = AssignmentHelper::fieldToType($item);

      if( array_search($type, $this->chain) !== false )
        continue;

      $index[] = $type.$value;
    }

    return implode('_', $index);
  }
}