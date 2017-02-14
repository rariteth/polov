<?php
namespace argilla\sitemap\collection;

use argilla\sitemap\entity\Location;

abstract class AbstractCollection implements CollectionInterface
{
  /** @var  string */
  protected $route;

  protected $changeFrequency = null;

  protected $priority = null;

  /** @var  \Closure */
  protected $urlBuilder;

  public function __construct($route, $props = [], \Closure $urlBuilder = null)
  {
    $this->route = $route;
    $this->urlBuilder = $urlBuilder === null ? function($route, $params = []) {
      return \Yii::app()->createAbsoluteUrl($route, $params);
    } : $urlBuilder;
    foreach ($props as $property => $value) {
      if(property_exists($this, $property)) {
        $this->{$property} = $value;
      }
    }
  }

  protected function getItem($params, $route = null)
  {
    return new Location($this->getUrl($params, $route), new \DateTime(), $this->changeFrequency, $this->priority);
  }
  /**
   * @param array $params
   *
   * @return mixed
   */
  protected function getUrl($params, $route = null)
  {
    $route = $route === null ? $this->route : $route;
    return call_user_func_array($this->urlBuilder, [$route, $params]);
  }
}