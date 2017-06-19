<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class MenuTree
{
  /**
   * @var MenuRepository
   */
  private $repository;

  static $menuType = 'BFrontendMenu';

  static $customMenuItemType = 'BFrontendCustomMenuItem';

  static $typeNameList = [
    'BFrontendMenu' => 'Меню',
    'BFrontendCustomMenuItem' => 'Элемент',
  ];

  public function __construct()
  {
    $this->repository = new MenuRepository();
  }

  public function getDataProvider()
  {
    $menu = [];
    $counter = 0;
    $tree = $this->createTree();
    $this->sortTree($tree);
    $this->fillListByTree($menu, $tree, $counter);

    return new CArrayDataProvider($menu, [
      'keyField' => 'id',
      'pagination' => [
        'pageSize' => 1000,
      ],
    ]);
  }

  protected function createTree()
  {
    $menu = $this->getPreparedMenu($this->repository->getMenuData());
    $menuItems = $this->getPreparedMenuItemData($this->repository->getMenuItemData());

    foreach($menu as $key => $item)
    {
      $menu[$key]['branches'] = $this->createBranch($item['indexTree'], $menuItems);
    }

    $this->setHasParent($menu, $menuItems);

    return $menu;
  }

  protected function sortTree(&$tree)
  {
    uasort($tree, SortingHelper::sortBy(['position', 'id']));

    foreach($tree as $key => $branch)
    {
      if( !empty($tree[$key]['branches']) )
      {
        $this->sortTree($tree[$key]['branches']);
      }
    }
  }

  protected function fillListByTree(&$list, $items, &$counter, $parentCssClass = null)
  {
    foreach($items as $item)
    {
      // Пропускаем уже привязанные пункты
      if( isset($item['hasParent']) && $item['hasParent'] )
        continue;

      if( $item['type'] == self::$menuType )
        $item['name'] = CHtml::tag('strong', [], $item['name']);

      $counter++;
      $item['cssClass'] = 'treegrid-'.$counter;
      if( !empty($parentCssClass) )
        $item = Arr::mergeElement($item, ['cssClass' => $parentCssClass]);

      $list[] = $item;
      if( $item['branches'] )
        $this->fillListByTree($list, $item['branches'], $counter, 'treegrid-parent-'.$counter);
    }
  }

  protected function createBranch($indexTree, $menuItems)
  {
    $branch = [];
    foreach($menuItems as $item)
    {
      if( $item['parentTree'] == $indexTree )
      {
        $item['branches'] = $this->createBranch($item['indexTree'], $menuItems);
        $branch[$item['indexTree']] = $item;
      }
    }

    return $branch;
  }

  protected function setHasParent(&$menu, $menuItems)
  {
    foreach($menuItems as $item)
    {
      if( $item['type'] == self::$menuType )
        $menu[$item['item_id']]['hasParent'] = true;
    }
  }

  protected function getPreparedMenuItemData($menuItems)
  {
    $extendedData = $this->getExtendedData($menuItems);

    foreach($menuItems as $key => $item)
    {
      $menuItems[$key]['indexTree'] = $this->createIndex($item['type'], $item['item_id']);
      $menuItems[$key]['parentTree'] = $this->createIndex(self::$menuType, $item['menu_id']);

      $data = Arr::get(Arr::get($extendedData, $item['type'], []), $item['item_id']);

      if( $name = Arr::get($data, 'name'))
        $menuItems[$key]['name'] = $name;

      if( $sysname = Arr::get($data, 'sysname'))
        $menuItems[$key]['sysname'] = $sysname;

      if( $url = Arr::get($data, 'url'))
        $menuItems[$key]['url'] = $url;

      $menuItems[$key]['typeName'] = Arr::get(self::$typeNameList, $item['type'], $item['type']);

      $menuItems[$key]['name'] = $data['name'];
      $menuItems[$key]['extendedData'] = $data;
    }

    return $menuItems;
  }

  protected function getExtendedData($menuItems)
  {
    $groupedData = [];

    foreach($menuItems as $key => $item)
    {
      $groupedData[$item['type']][$item['item_id']] = $item['item_id'];
    }

    $extendedData = [];
    $customMenuItemsIdList = Arr::cut($groupedData, 'BFrontendCustomMenuItem');
    $extendedData['BFrontendCustomMenuItem'] = $this->repository->getMenuCustomItem($customMenuItemsIdList);

    $menuIdList = Arr::cut($groupedData, 'BFrontendMenu');
    $extendedData['BFrontendMenu'] = $this->repository->getMenuData($menuIdList);

    foreach($groupedData as $modelName => $idList)
    {
      $extendedData[$modelName] = $this->repository->getMenuByModel($modelName, $idList);
    }

    return $extendedData;
  }

  protected function getPreparedMenu($menu)
  {
    foreach($menu as $key => $item)
    {
      $menu[$key]['indexTree'] = $this->createIndex(self::$menuType, $item['id']);
      $menu[$key]['parentTree'] = 0;
      $menu[$key]['hasParent'] = false;
      $menu[$key]['type'] = self::$menuType;
      $menu[$key]['typeName'] = Arr::get(self::$typeNameList, self::$menuType);
      $menu[$key]['item_id'] = $item['id'];
      $menu[$key]['position'] = 0;
      $menu[$key]['img'] = '';
      $menu[$key]['css_class'] = '';
    }

    return $menu;
  }

  protected function createIndex($type, $id)
  {
    return $type.$id;
  }
}