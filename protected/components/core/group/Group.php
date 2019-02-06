<?php
/*
    Пирмер использования с GroupList:

    $groupList = new GroupList();
    $groupList->addGroup(new Group('Отзывы', Review::TYPE_BASE));
    $groupList->addGroup(new Group('Звёздные отзывы', Review::TYPE_STAR));

    foreach($models as $model)
    {
      if( $group = $groupList->getGroup($model->type) )
      {
        $this->setBehaviors($model);
        $group->addItem($model);
      }
    }

    Примепр испольования в шаблоне:

    <?php if( $star = $groupList->getFilledGroup(Review::TYPE_STAR) ) {?>
      <?php foreach($star->getItems() as  $item) {?>
          <?php $this->renderPartial('_star_item', ['item' => $item]);?>
      <?php }?>
    <?php }?>

*/

namespace argilla\core\group;
use argilla\core\property\IProperty;
use argilla\core\property\PropertyTrait;

/**
 * Class Group - Компонент для групировки элементов
 *
 * @package argilla\core\group
 */
class Group implements IProperty
{
  use PropertyTrait;

  private $id;

  private $name;

  private $items = [];

  public function __construct($name = null, $id = null)
  {
    if( !is_null($name) )
      $this->name = $name;

    if( !is_null($id) )
      $this->id = $id;
  }

  public function addItem($item)
  {
    $this->items[] = $item;
  }

  public function setItems($items)
  {
    $this->items = $items;
  }

  public function getItems()
  {
    return $this->items;
  }

  public function getLimitedItems($limit)
  {
    return array_slice($this->items, 0, $limit);
  }

  /**
   * @return integer
   */
  public function count()
  {
    return count($this->items);
  }

  public function getId()
  {
    return $this->id;
  }

  public function setId($id)
  {
    $this->id = $id;
  }

  public function getName()
  {
    return $this->name;
  }

  public function setName($name)
  {
    $this->name = $name;
  }

  public function isNotEmpty()
  {
    return !empty($this->items);
  }
}