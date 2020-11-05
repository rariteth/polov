<?php
namespace argilla\modules\merlion\components;

use argilla\modules\merlion\api\wsdlClasses\ItemsResult;
use Arr;

class StructureCollator
{
  protected $collateList;

  protected $replaceBrandsList = [];

  protected $collateIdList = [];

  public function __construct(array $collateList=[])
  {
    $this->collateIdList = $collateList;
    $this->collateList = $this->convertIdListToNameList($collateList);
  }

  /**
   * @param array $replaceBrandsList
   *
   * @return StructureCollator
   */
  public function setReplaceBrandsList(array $replaceBrandsList): StructureCollator
  {

    foreach($replaceBrandsList as $value => $replacement)
    {
      $this->replaceBrandsList[mb_strtolower($value)] = $replacement;
    }

    return $this;
  }

  public function collate(array &$data)
  {
    foreach($data as $item)
    {
      $this->collateItem($item);
    }
  }

  /**
   * @return array
   */
  public function getCollateIdList(): array
  {
    return $this->collateIdList;
  }

  protected function collateItem(ItemsResult $item)
  {
    $this->replaceBrand($item);
    $item->setGroupName1(mb_ucfirst(mb_strtolower($item->getGroupName1())));
    $item->setGroupName2(mb_ucfirst(mb_strtolower($item->getGroupName2())));
    $item->setGroupName3(mb_ucfirst(mb_strtolower($item->getGroupName3())));

    if( empty($this->collateList) )
      return;

    $replaceData = [];
    if( isset($this->collateList[$item->getGroupCode3()]) )
    {
      $replaceData = $this->collateList[$item->getGroupCode3()];
    }
    else if(isset($this->collateList[$item->getGroupCode2()]))
    {
      $replaceData = $this->collateList[$item->getGroupCode2()];
    }
    else if(isset($this->collateList[$item->getGroupCode1()]))
    {
      $replaceData = $this->collateList[$item->getGroupCode1()];
    }
    else if( count($this->collateList) == 1 ) // Если выбрана одна категория, то делаем подмену для товаров у кторогох указана другая основная категория
    {
      $replaceData = reset($this->collateList);
    }
    else if( isset($this->collateList[$item->getRequestCategoryId()]) )
    {
      $replaceData = $this->collateList[$item->getRequestCategoryId()];
    }
    else
    {
      $breakPoint = true;
    }

    $this->replace($replaceData, $item);
  }

  protected function replaceBrand(ItemsResult $item)
  {
    $item->setBrand(mb_ucfirst(mb_strtolower($item->getBrand())));

    if( empty($this->replaceBrandsList) )
      return;

    $key = strtolower($item->getBrand());
    if( isset($this->replaceBrandsList[$key]) )
      $item->setBrand($this->replaceBrandsList[$key]);
  }

  protected function replace($replaceData, ItemsResult $item)
  {
    foreach($replaceData as $attribute => $value)
    {
      switch($attribute)
      {
        case "partition":
          $item->setGroupName1($value);
        break;

        case "section":
          $item->setGroupName2($value);
        break;

        case "type":
          $item->setGroupName3($value);
        break;
      }
    }
  }

  protected function convertIdListToNameList($collateList)
  {
    $structureIdList = [];
    foreach($collateList as $merlionCategoryId => $list)
    {
      foreach($list as $structureElement => $id)
      {
        if( empty($id) )
          continue;

        $structureIdList[$structureElement][$id] = $id;
      }
    }

    $dao = new \DaoAssignment();
    $structureData = [];
    foreach($structureIdList as $structureElement => $idList)
    {
      $structureData[$structureElement] = Arr::indexBy($dao->getStructureElements("{{product_{$structureElement}}}", ['id' => $idList]), 'id');
    }

    $nameList = [];
    foreach($collateList as $merlionCategoryId => $list)
    {
      foreach($list as $structureElement => $id)
      {
        $nameList[$merlionCategoryId][$structureElement] = isset($structureData[$structureElement][$id]) ? $structureData[$structureElement][$id]['name'] : "";
      }
    }

    return $nameList;
  }
}