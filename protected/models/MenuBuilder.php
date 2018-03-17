<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */
class MenuBuilder extends BaseMenuBuilder
{
  public function getTopMenu()
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = $this->getPartitionSectionTypeMenu();

    foreach($menu as $key => $item)
    {
      if( empty($item['items']) )
        continue;

      $menu[$key]['itemOptions']['class']= 'has-dropdown';

      foreach($item['items'] as $keySubmenu => $itemSubmenu)
      {
        if( empty($itemSubmenu['items']) )
          continue;

        $menu[$key]['items'][$keySubmenu]['itemOptions']['class']= 'has-dropdown js-first-level-anchor';
        $menu[$key]['items'][$keySubmenu]['submenuOptions']['class'] = 'dropdown dropdown_second-level';
      }
    }

    /*$menu[] = [
      'label' => 'Скидки',
      'url' => '#'
    ];*/

    $menu[] = [
      'label' => 'Бренды',
      'url' => ['product/categories']
    ];

    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  /**
   * @return array
   */
  public function getPartitionSectionTypeMenu()
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = array();
    $assignments = $this->getAssignments();

    foreach($assignments as $item)
    {
      if( !empty($item['partition_id']) && !isset($menu[$item['partition_id']]) )
      {
        $menu[$item['partition_id']] = $this->buildPartitionItem($item);
      }

      if( !empty($item['section_id']) && !isset($menu[$item['partition_id']]['items'][$item['section_id']]) )
      {
        $menu[$item['partition_id']]['items'][$item['section_id']] = $this->buildSectionItem($item);
      }

      if( !empty($item['type_id']) && !isset($menu[$item['partition_id']]['items'][$item['section_id']]['items'][$item['type_id']]) )
      {
        $menu[$item['partition_id']]['items'][$item['section_id']]['items'][$item['type_id']] = $this->buildTypeItem($item);
      }
    }

    $this->sortRecursive($menu);
    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  public function getSectionMenuByPartitionId($partitionId)
  {
    if( $menu = Arr::get($this->getPartitionSectionTypeMenu(), $partitionId) )
      return $menu['items'];

    return [];
  }

  private function buildPartitionItem($item)
  {
    return array(
      'label' => $item['partition_name'],
      'position' => $item['partition_position'],
      'url' => array('product/partition', 'partition' => $item['partition_url']),
      'items' => array(),
    );
  }

  private function buildSectionItem($item)
  {
    return array(
      'label' => $item['section_name'],
      'position' => $item['section_position'],
      'url' => array('product/section', 'section' => $item['section_url']),
      'items' => array(),
    );
  }

  private function buildTypeItem($item)
  {
    return array(
      'label' => $item['type_name'],
      'position' => $item['type_position'],
      'url' => array('product/type', 'type' => $item['type_url']),
      //'img' => $this->buildImage($item['type_img']),
      //'icon' => $this->buildImage($item['type_icon']),
    );
  }
}
