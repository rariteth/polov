<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\url;

use Yii, Arr, Utils;

Yii::import('frontend.share.helpers.Arr');
Yii::import('frontend.share.helpers.Utils');

class UrlFilterCoder
{
  protected $filerSuffix = '/';

  protected $paramDelimiter = '-';

  public $findDelimiterOnRight = false;

  public function encode($uri, $filterKey, $params)
  {
    if( empty($params) )
      return $uri;

    list($uri, $get) = $this->cutGetParams($uri);

    $url = $uri.$filterKey.$this->filerSuffix;
    $page = Arr::cut($params, 'page');

    ksort($params);

    $counter = 0;
    foreach($params as $key => $value)
    {
      if( is_array($value) )
        $value = reset($value);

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

    if( preg_match('/\/'.$filterKey.'\\'.$this->filerSuffix.'(.*)/', $uri, $matches) )
    {
      $uri = str_replace($matches[0], '/', $uri);
      $params = explode('/', trim($matches[1], '/'));

      foreach($params as $param)
      {
        $this->parseUrlElement($param, $params, $filterParams, $uri);
      }
    }

    $url = $this->concatGetParams($uri, $get);

    return [$url, $filterParams];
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

  protected function createUrlElement($key, $value)
  {
    return $key.$this->paramDelimiter.$value;
  }

  protected function parseUrlElement($param, $params, &$filterParams, &$uri)
  {
    if( end($params) == $param && preg_match('/^\d+$/', $param, $matches) )
    {
      $uri .= $param;
    }
    else
    {
      list($key, $value) = $this->splitParam($param);
      $filterParams[$key] = $value;
    }
  }

  protected function splitParam($param)
  {
    $delimiterPosition = $this->findDelimiterOnRight ? strrpos($param, $this->paramDelimiter) : strpos($param, $this->paramDelimiter);
    $key = substr($param, 0, $delimiterPosition);
    $value = substr($param, $delimiterPosition + 1);

    return [$key, $value];
  }
}