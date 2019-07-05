<?php
namespace argilla\core\group;

class GroupList
{
  /**
   * @var Group[]
   */
  private $list = [];

  public function addGroup(Group $group, $key = null)
  {
    if( $key !== null )
      $index = $key;
    else
    {
      $index = !is_null($group->getId())? $group->getId() : $key;
      if( $index === null )
        $index = count($this->list);
    }

    $this->list[$index] = $group;
  }

  /**
   * @param $index - или $key
   *
   * @return Group|null
   */
  public function getFilledGroup($index)
  {
    if( !isset($this->list[$index]) )
      return null;

    if( !$this->list[$index]->isNotEmpty() )
      return null;

    return $this->list[$index];
  }

  /**
   * @param $index
   *
   * @return Group|null
   */
  public function getGroup($index)
  {
    return isset($this->list[$index]) ? $this->list[$index] : null;
  }

  /**
   * @return Group[]
   */
  public function getAllFilled()
  {
    return array_filter($this->getAll(), function (Group $group) {
      return $group->isNotEmpty();
    });
  }

  /**
   * @return \Generator
   */
  public function getAllFilledItems()
  {
    foreach($this->getAllFilled() as $group)
    {
      foreach($group->getItems() as $item)
      {
        yield $item;
      }
    }
  }

  public function countFilledItems()
  {
    return count(iterator_to_array($this->getAllFilledItems()));
  }

  /**
   * @return Group[]
   */
  public function getAll()
  {
    return $this->list;
  }

  public function isNotEmpty()
  {
    return !empty($this->getAllFilled());
  }

  /**
   * Пример:
   * $groupList->sortByCallback(SortingHelper::sortByPosition());
   * $groupList->sortByCallback(SortingHelper::sortBy(['property1', 'property2']));
   * $groupList->sortByCallback(function($a, $b){ ... });
   * @param callable $callback
   */
  public function sortByCallback(callable $callback)
  {
    uasort($this->list, $callback);
  }
}