<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class UrlFilterCoder
{
  public function encode($uri, $filterKey, $params)
  {
    if( empty($params) )
      return $uri;

    list($uri, $get) = $this->cutGetParams($uri);

    $url = $uri.$filterKey.'_';
    $page = Arr::cut($params, 'page');

    ksort($params);

    $counter = 0;
    foreach($params as $key => $value)
    {
      if( is_array($value) )
        $value = reset($value);

      if( $counter > 0 )
        $url .= '/';

      $url .= $key.'_'.$value;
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

    if( preg_match('/\/'.$filterKey.'_(.*)/', $uri, $matches) )
    {
      $uri = str_replace($matches[0], '/', $uri);
      $params = explode('/', trim($matches[1], '/'));

      foreach($params as $param)
      {
        $delimiterPosition = strrpos($param, '_');

        if( end($params) == $param && $delimiterPosition === false )
        {
          $uri .= $param;
        }
        else
        {
          $key = substr($param, 0, $delimiterPosition);
          $value = substr($param, $delimiterPosition + 1);
          $filterParams[$key] = $value;
        }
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
}