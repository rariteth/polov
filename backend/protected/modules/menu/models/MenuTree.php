<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class MenuTree
{
  private $builder;

  public function __construct()
  {
    $this->builder = new CDbCommandBuilder(Yii::app()->db->getSchema());
  }

  public function getDataProvider()
  {
    $menu = $this->getMenuData();
    $menuItems = $this->getMenuItemData();
    $list = Arr::getChain($menuItems, 'BFrontendMenu4');

    foreach($menu as $item)
    {
      $id = 'BFrontendMenu'.$item['id'];
      $menuItems[$id] = [
        'id' => $id,
        'parent' => 0
      ];
    }

    return new CArrayDataProvider([], [
      'keyField' => 'id',
      'pagination' => [
        'pageSize' => 1000,
      ],
    ]);
  }

  protected function getMenuItemData()
  {
    $command = $this->builder->createFindCommand('{{menu_item}}', new CDbCriteria());

    $data = [];
    foreach($command->queryAll() as $item)
    {
      $index = $item['type'].$item['item_id'];
      $data[$index] = [
        'id' => $index,
        'parent' => 'BFrontendMenu'.$item['menu_id'],
        'position' => $item['position']
      ];
    }

    return $data;
  }

  protected function getMenuData()
  {
    $command = $this->builder->createFindCommand('{{menu}}', new CDbCriteria());

    return Arr::indexBy($command->queryAll(), 'id');
  }
}