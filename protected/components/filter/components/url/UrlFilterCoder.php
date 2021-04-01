<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\url;

use argilla\core\arr\ArrayFilterInterface;
use argilla\core\arr\ArraySortInterface;
use Yii, Arr, Utils;

Yii::import('frontend.share.helpers.Arr');
Yii::import('frontend.share.helpers.Utils');

class UrlFilterCoder
{
  protected $filerSuffix = '/';

  protected $paramDelimiter = '-';

  protected $valueDelimiter = '-and-';

  protected $sortClass;

  public $findDelimiterOnRight = false;

  public function encode($uri, $filterKey, $params)
  {
    if( empty($params) )
      return $uri;

    list($uri, $get) = $this->cutGetParams($uri);

    $url = $uri.$filterKey.$this->filerSuffix;
    $page = Arr::cut($params, 'page');

    $this->sort($params);

    $counter = 0;
    foreach($params as $key => $value)
    {
      $value = is_array($value) ? $value : [$value => $value];
      asort($value);

      if( $counter > 0 )
        $url .= '/';

      $url .= $this->createUrlElement($key, $value);
      $counter++;
    }

    $url .= '/';

    if( !empty($page) )
      $url .= $page.'/';

    return $this->concatGetParams($url, $get);
  }

  public function decode($uri, $filterKey)
  {
    $filterParams = [];
    list($uri, $get) = $this->cutGetParams($uri);

    if( preg_match('/[^\/]+(\/'.$filterKey.'\\'.$this->filerSuffix.')(.*)/', $uri, $matches) )
    {
      //$uri = str_replace($matches[0], '/', $uri);
      $uri = str_replace($matches[1].$matches[2], '/', $uri);
      $params = explode('/', trim($matches[2], '/'));

      foreach($params as $param)
      {
        $this->parseUrlElement($param, $params, $filterParams, $uri);
      }
    }

    $url = $this->concatGetParams($uri, $get);

    $this->sort($filterParams);
    
    return [$url, $filterParams];
  }

  public function setSortClass(ArraySortInterface $sortClass)
  {
    $this->sortClass = $sortClass;
  }

  protected function sort(array &$params)
  {
    ksort($params);

    if( $this->sortClass instanceof  ArraySortInterface )
      $this->sortClass->sort($params);
  }

  protected function cutGetParams($url)
  {
    $data = Arr::extract(parse_url($url), ['path', 'query']);

    return [$data['path'], $data['query']];
  }

  protected function concatGetParams($uri, $get)
  {
    return Utils::buildUrl(['path' => $uri, 'query' => $get]);
  }

  protected function createUrlElement($key, array $value)
  {
    $encodedValues = [];
    foreach($value as $item)
    {
      $encodedValues[] = urlencode($item);
    }

    return $key.$this->paramDelimiter.implode($this->valueDelimiter, $encodedValues);
  }

  protected function parseUrlElement($param, $params, &$filterParams, &$uri)
  {
    if( end($params) == $param && preg_match('/^\d+$/', $param, $matches) )
    {
      $uri .= $param;
    }
    else
    {
      list($key, $valueList) = $this->splitParam($param);
      $filterParams[$key] = $valueList;
    }
  }

  protected function splitParam($param)
  {
    $delimiterPosition = $this->findDelimiterOnRight ? strrpos($param, $this->paramDelimiter) : strpos($param, $this->paramDelimiter);
    $key = substr($param, 0, $delimiterPosition);
    $value = substr($param, $delimiterPosition + 1);
    $valueList = $this->splitValue($value);


    return [$key, $valueList];
  }

  protected function splitValue($value)
  {
    $valueList = [];
    foreach(preg_split('/'.$this->valueDelimiter.'/', $value) as $item)
    {
      $item = urldecode($item);
      $valueList[$item] = $item;
    }

    return $valueList;
  }
}