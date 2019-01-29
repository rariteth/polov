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
    $index = !is_null($group->getId())? $group->getId() : $key;
    if( $key === null )
      $index = count($this->list);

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
   * @return Group[]
   */
  public function getAll()
  {
    return $this->list;
  }

  public function isNotEmpty()
  {
    return !empty($this);
  }
}