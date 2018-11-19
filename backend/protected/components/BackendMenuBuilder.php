<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BackendMenuBuilder
{
  /**
   * @var BMenu
   */
  private $menu;

  private $built;

  public function __construct()
  {
    $this->menu = new BMenu();
    $this->built = false;
  }

  /**
   * @return array
   * @throws CException
   */
  public function getFirstLevel()
  {
    $this->build();
    return $this->menu->getGroups();
  }

  /**
   * @return array|mixed
   * @throws CException
   */
  public function getSecondLevel()
  {
    $menu = $this->menu->getModules(false);
    if( isset($menu[Yii::app()->controller->getId()]) )
    {
      $menu[Yii::app()->controller->getId()]['active'] = true;
    }
    else
    {
      $tree = $this->menu->tree;

      if( empty($tree[$this->menu->currentGroup]['items']) )
        return [];

      foreach($tree[$this->menu->currentGroup]['items'] as $moduleId => $item)
      {
        if( isset($item['active']) && $item['active'] )
        {
          $menu[$moduleId]['active'] = true;
          break;
        }
      }
    }

    return $menu;

    /*    $tree = $this->menu->tree;

    if( !isset($tree[$this->menu->currentGroup]['items']) )
      return null;

    if( count($tree[$this->menu->currentGroup]['items']) < 2 )
      return null;

    return $tree[$this->menu->currentGroup]['items'];*/

  }

  /**
   * @param $moduleKey
   *
   * @return null
   * @throws CException
   */
  public function getThirdLevel($moduleKey)
  {
    $this->build();

    $tree = $this->menu->tree;

    if( !isset($tree[$this->menu->currentGroup]['items'][$moduleKey]['items']) )
      return null;

    if( count($tree[$this->menu->currentGroup]['items'][$moduleKey]['items']) < 2 )
      return null;

   return $tree[$this->menu->currentGroup]['items'][$moduleKey]['items'];
  }

  public function addSecondLevelElement($firstLevelIndex, $elementData)
  {
    $this->menu->modules[$firstLevelIndex][$elementData['id']] = $elementData;
    //$this->menu->tree[$firstLevelIndex]['items'][$elementData['id']] = $elementData;
  }

  public function addThirdLevelElement($firstLevelIndex, $secondLevelIndex, $elementData)
  {
    $this->menu->tree[$firstLevelIndex]['items'][$secondLevelIndex]['items'][$elementData['id']] = $elementData;
  }

  /**
   * @throws CException
   */
  private function build()
  {
    if( !$this->built )
    {
      $this->menu->init();
      $this->built = true;
      $this->activeMenu();
    }
  }

  private function activeMenu()
  {
    foreach($this->menu->tree as $firstIndex => $firstLevel)
    {
      if( empty($firstLevel['items']) )
        continue;

      foreach($firstLevel['items'] as $secondIndex => $secondLevel)
      {
        if( empty($secondLevel['items']) )
          continue;

        foreach($secondLevel['items'] as $thirdIndex => $thirdLevel)
        {
/*          if( isset($thirdLevel['id']) )
          {
            if( $thirdLevel['id'] == Yii::app()->controller->id )
            {
              $this->menu->tree[$firstIndex]['items'][$secondIndex]['items'][$thirdIndex]['active'] = true;
            }
          }
          else*/
          {
            $thirdLevelUrl = trim($thirdLevel['url'], '/');

            if( strpos(trim(Yii::app()->request->getRequestUri(), '/'), $thirdLevelUrl) === 0 )
            {
              $this->menu->tree[$firstIndex]['items'][$secondIndex]['items'][$thirdIndex]['active'] = true;
              $this->menu->tree[$firstIndex]['items'][$secondIndex]['active'] = true;
            }
          }
        }
      }
    }
  }
}