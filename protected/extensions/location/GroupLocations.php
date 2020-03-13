<?php
namespace argilla\ext\location;

use argilla\core\group\Group;
use argilla\core\group\GroupList;

class GroupLocations
{

  private $locale = 'RU_ru';
  /** @var \argilla\ext\location\LocationObject[]  */
  private $locationList;

  public function __construct(array $locationList)
  {
    $this->locationList = $locationList;
  }

  public function getRegionAlphabet()
  {
    $groupList = new GroupList();

    $counter = 0;

    foreach($this->getRegionGroup()->getAllFilled() as $subGroup)
    {
      $this->sortGroupByCity($subGroup);

      $symbol = $subGroup->getName() ? mb_strtoupper(mb_substr($subGroup->getName(), 0, 1)) : ' ';

      $group = $groupList->getGroup($symbol);
      if( !$group )
        $group = new Group($symbol, $symbol);
      $group->addItem($subGroup);
      $group->setPropertyValue('index', 'region'.$counter++);
      $groupList->addGroup($group, $symbol);
    }

    $this->sortGroupItemsByName($groupList);
    $this->sortByAlphabet($groupList);

    return $groupList;
  }

  public function getRegionGroup(): GroupList
  {
    $groupList = new GroupList();

    $counter = 0;
    foreach($this->locationList as $key => $location)
    {
      $region = $location->getRegion() ? $location->getRegion() : ' ';

      $group = $groupList->getGroup($region);
      if( !$group )
        $group = new Group($region);
      $group->addItem($location);
      $group->setName($location->getRegion());
      $group->setPropertyValue('index', 'city'.$counter++);
      $groupList->addGroup($group, $region);
    }

    return $groupList;
  }

  private function sortByAlphabet(GroupList $groupList)
  {
    $collator = new \Collator($this->locale);

    $groupList->sortByCallback(function (Group $a, Group $b) use($collator) {
      return $collator->compare($a->getName(), $b->getName());
    });
  }

  private function sortGroupByCity(Group $group)
  {
    $this->sortByMethod($group, 'getCity');
  }

  private function sortGroupItemsByName(GroupList $groupList)
  {
    $items = $groupList->getAllFilled();
    foreach($items as $group)
    {
      $this->sortByMethod($group, 'getName');
    }
  }

  private function sortByMethod(Group $group, string $method)
  {
    if( !$group->isNotEmpty() )
      return;

    $items = $group->getItems();
    $collator = new \Collator($this->locale);
    uasort($items, function ($a, $b) use ($collator, $method) {
      return $collator->compare($a->{$method}(), $b->{$method}());
    });
    $group->setItems($items);
  }
}