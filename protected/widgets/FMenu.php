<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.widgets
 */

Yii::import('zii.widgets.CMenu');

class FMenu extends CMenu
{
  public $route;

  public $onlyActiveItems = false;

  public $itemWrapperTag;

  public $menuWrapperTag = 'ul';

  private $depth = 0;

  public function init()
  {
    $this->htmlOptions['id'] = $this->getId();

    $routes = !empty($this->controller->activeUrl) ? $this->controller->activeUrl : $this->controller->route;

    if( !is_array($routes) || !is_array(Arr::reset($routes)) )
      $routes = array($routes);

    $this->items = $this->normalizeItems($this->items, $routes, $hasActiveChild);
  }

  protected function isItemActive($item, $routes)
  {
    foreach($routes as $route)
    {
      if( $this->isItemActiveOne($item, $route) )
        return true;
    }

    return false;
  }
  
  protected function isItemActiveOne($item, $route)
  {
    if( is_array($route) )
    {
      $params = array_slice($route, 1);
      $route  = $route[0];
    }
    else
      $params = $_GET;
    
    if( isset($item['url']) )
    {
      if( is_array($item['url']) && !strcasecmp(trim($item['url'][0], '/'), $route) )
      {
        if( isset($item['url']['#']) )
          unset($item['url']['#']);
        if( count($item['url']) > 1 )
        {
          $url = $item['url'];
          
          foreach(array_splice($url, 1) as $name => $value)
          {
            if( !isset($params[$name]) || $params[$name] != $value )
              return false;
          }
        }
        
        return true;
      }
      else
      {
        return self::isActiveItem($item);
      }
    }
    
    return false;
  }

  protected function renderMenuRecursive($items)
  {
    $this->depth++;

    if( $this->onlyActiveItems )
    {
      foreach( $items as $i => $item )
        if( !$item['active'] )
          $items[$i]['items'] = array();
    }

    $count = 0;
    $n = count($items);
    foreach( $items as $item )
    {
      $count++;
      $options = isset($item['itemOptions']) ? $item['itemOptions'] : array();
      $class   = array();
      if( $item['active'] && $this->activeCssClass != '' )
        $class[] = $this->activeCssClass;
      if( $count === 1 && $this->firstItemCssClass !== null )
        $class[] = $this->firstItemCssClass;
      if( $count === $n && $this->lastItemCssClass !== null )
        $class[] = $this->lastItemCssClass;
      if( $this->itemCssClass !== null )
        $class[] = $this->itemCssClass;
      if( $class !== array() )
      {
        if( empty($options['class']) )
          $options['class'] = implode(' ', $class);
        else
          $options['class'] .= ' '.implode(' ', $class);
      }

      echo CHtml::openTag('li', $options);

      if( isset($this->itemWrapperTag) && $this->depth == 1 )
        echo CHtml::openTag($this->itemWrapperTag);

      $menu = $this->renderMenuItem($item);
      if( isset($this->itemTemplate) || isset($item['template']) )
      {
        $template = isset($item['template']) ? $item['template'] : $this->itemTemplate;
        echo strtr($template, array('{menu}' => $menu));
      }
      else
        echo $menu;

      if( isset($item['items']) && count($item['items']) )
      {
        ob_start();
        echo "\n".CHtml::openTag('ul', isset($item['submenuOptions']) ? $item['submenuOptions'] : $this->submenuHtmlOptions)."\n";
        $this->renderMenuRecursive($item['items']);
        echo CHtml::closeTag('ul')."\n";
        $submenu = ob_get_clean();

        if (isset($item['submenuTemplate']))
            echo strtr($item['submenuTemplate'], array('{submenu}' => $submenu));
        else
            echo $submenu;
      }

      if( isset($this->itemWrapperTag) && $this->depth == 1 )
        echo CHtml::closeTag($this->itemWrapperTag);

      echo CHtml::closeTag('li')."\n";
    }

    $this->depth--;
  }

  /**
   * Renders the menu items.
   * @param array $items menu items.
   */
  protected function renderMenu($items)
  {
    if(count($items))
    {
      if ($this->menuWrapperTag) echo CHtml::openTag($this->menuWrapperTag, $this->htmlOptions)."\n";
      $this->renderMenuRecursive($items);
      if ($this->menuWrapperTag) echo CHtml::closeTag($this->menuWrapperTag);
    }
  }
  
  protected function renderMenuItem($item)
  {
    if( isset($item['url']) )
    {
      $label = $this->linkLabelWrapper === null ? $item['label'] : CHtml::tag($this->linkLabelWrapper, $this->linkLabelWrapperHtmlOptions, $item['label']);
      
      if( $item['active'] )
        return CHtml::link($label, null, isset($item['linkOptions']) ? $item['linkOptions'] : array());
      else
        return CHtml::link($label, $item['url'], isset($item['linkOptions']) ? $item['linkOptions'] : array());
    }
    else
      return CHtml::tag('span', isset($item['linkOptions']) ? $item['linkOptions'] : array(), $item['label']);
  }
  
  public static function isActiveItem($item)
  {
    $request = preg_replace('#(.+)\?.*#', '$1', Yii::app()->request->getCurrentFilterUrl());
    
    return (CHtml::normalizeUrl($item['url']) == $request);
  }
  
}