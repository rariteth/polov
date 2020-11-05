<?php
namespace argilla\modules\merlion\components\data;

use argilla\modules\merlion\api\wsdlClasses\CatalogResult;

class TreeDecorator
{
  public function getList(array $catalogList): array
  {
    $list = [];

    array_walk($catalogList, function (CatalogResult $item) use (&$list) {
      $list[$item->getID()] = new \ArrayObject([
        'id' => $item->getID(),
        'type' => 'merlion',
        'text' => $item->getDescription(),
        //'name' => 'merlion['.$item->getID().']',
        'selected' => false,
        'children' => [],
        'parent' => $item->getID_PARENT(),
      ]);
    });

    return $list;
  }

  public function getTree(array $catalogList): array
  {
    $list = $this->getList($catalogList);

    $tree = [];
    array_walk($list, function (\ArrayObject $item, $key) use (&$tree, $list) {
      $item['parent'] = isset($list[$item['parent']]) ? $list[$item['parent']] : null;
      if( !empty($item['parent']) )
      {
        $list[$item['parent']['id']]['children'][] = $item;
      }
      else
      {
        $tree[$key] = $item;
      }
    });

    $this->setName($tree);
    //uasort($tree, \SortingHelper::sortBy(['text']));
    $this->sortTree($tree);

    return $tree;
  }

  public function sortTree(&$tree)
  {
    uasort($tree, \SortingHelper::sortBy(['text']));
    foreach($tree as $key => $item)
    {
      if( !empty($item['children']) )
        $this->sortTree($tree[$key]['children']);
    }
  }

  public function findInTreeByAttribute($attribute, $value, $tree)
  {
    foreach($tree as $item)
    {
      if( $item[$attribute] == $value )
        return $item;

      if( !empty($item['children']) )
      {
        if( $result = $this->findInTreeByAttribute($attribute, $value, $item['children']) )
          return $result;
      }
    }

    return null;
  }

  public function findInTreeByIndex($value, $tree)
  {
    foreach($tree as $index => $item)
    {
      if( $index == $value )
        return $item;

      if( !empty($item['children']) )
      {
        if( $result = $this->findInTreeByIndex($value, $item['children']) )
          return $result;
      }
    }

    return null;
  }

  public function setName($element, &$chain = [])
  {
    if( is_array($element) )
    {
      foreach($element as $item)
      {
        $this->setName($item);
      }
    }
    else
    {
      $chain[] = $element['id'];
      $element['name'] = 'merlion['.implode('][', $chain).']';

      foreach($element['children'] as $item)
      {
        $innerChain = $chain;
        $this->setName($item, $innerChain);
        $item['name'] = 'merlion['.implode('][', $innerChain).']';
      }
    }
  }

  public function walkRecursive(&$tree, callable $callback)
  {
    foreach($tree as $key => $item)
    {
      call_user_func($callback, $item);

      if( !empty($item['children']) )
        $this->walkRecursive($tree[$key]['children'], $callback);
    }
  }
}