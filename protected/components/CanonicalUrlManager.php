<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @link http://help.yandex.ru/webmaster/?id=1111858#canonical
 */
Yii::import('backend.modules.seo.models.Canonical');

class CanonicalUrlManager
{
  protected $canonicalUrl;

  /**
   * @var FUrlManager
   */
  protected $urlManager;

  public function __construct(CUrlManager $urlManager)
  {
    $this->urlManager = $urlManager;
  }

  public function getUrl()
  {
    if( Yii::app()->controller instanceof ErrorController )
      return null;

    if( is_null($this->canonicalUrl) )
    {
      if( $exception = $this->findException(Yii::app()->controller->getCurrentUrl()) )
        $url = trim($exception->canonical, '/');
      else
      {
        if( Yii::app()->request instanceof FilterHttpRequest )
          $url = ltrim(Yii::app()->request->getCurrentFilterUrl(), '/');
        else
          $url = Yii::app()->request->getPathInfo();
      }

      $this->canonicalUrl = $this->createUrl($url);
    }

    return $this->removeParams($this->canonicalUrl);
  }

  public function setUrl($canonicalUrl)
  {
    if( $exception = $this->findException($canonicalUrl) )
    {
      $this->canonicalUrl = Yii::app()->request->getHostInfo().$exception->canonical;
    }
    else
    {
      $this->canonicalUrl = $canonicalUrl;
    }
  }

  /**
   * Наворотили херню какую-то, теперь нужно отдельно обрезать параметры запроса у урла принудительно
   * Передаётся урл, все параметры удаляются, остаются только те что прописаны в canonicalParams правила маршрута
   * @param $url
   *
   * @return mixed|string
   */
  public function removeParams($url)
  {
    $query = [];
    foreach($this->urlManager->rule->canonicalParams as $param)
      if($value = Yii::app()->request->getParam($param))
        $query[$param] = $value;

    $_url = parse_url($url);
    $_url['query'] = $query;
    $_url = Utils::buildUrl($_url);
    return $_url;
  }

  /**
   * @param $url
   *
   * @return Canonical|null
   */
  protected function findException($url)
  {
    $url = strtr($url, [Yii::app()->request->getHostInfo() => '']);

    $canonicalExceptions = Canonical::model()->visible()->sort()->findAll();

    foreach($canonicalExceptions as $canonical)
    {
      if( Utils::urlCompare($url, $canonical->url_mask, $canonical->regular_expression) )
        return $canonical;
    }

    return null;
  }

  protected function createUrl($uri)
  {
    $request = Yii::app()->request;
    $path = Utils::normalizeUrl('/'.CHtml::encode($uri));

    if( !Yii::app()->errorHandler->error && $path )
      $path = Yii::app()->urlManager->createPath($path);

    $url = array(
      'host' => $request->getHostInfo(),
      'path' => $this->removePageUrl($path),
      'query' => array(),
    );

    if( Yii::app()->urlManager->rule )
      foreach(Yii::app()->urlManager->rule->canonicalParams as $param)
        if( $value = $request->getParam($param) )
          $url['query'][$param] = $value;

    return Utils::buildUrl($url);
  }

  protected function removePageUrl($path)
  {
    $rule = $this->urlManager->getCurrentRule();
    $pageIndex = $this->getPageIndex($rule);

     if( is_null($pageIndex) )
       return $path;

    $urlData = explode('/', $path);
    $actualIndex = 0;
    foreach($urlData as $index => $item)
    {
      if( $pageIndex == $actualIndex && !empty($item) )
        unset($urlData[$index]);

      if( !empty($item) )
        $actualIndex++;
    }

    return implode('/', $urlData);
  }

  private function getPageIndex($rule)
  {
    $pattern = str_replace('/$/u', '', $rule->pattern);
    $pattern = str_replace('\/', '/', $pattern);
    $pattern = trim($pattern, '/');
    $patternData = explode('/', $pattern);

    $paramIndex = null;
    foreach($patternData as $index => $string)
    {
      if( strpos($string, '<page>') !== false )
      {
        $paramIndex = $index;
        break;
      }
    }

    if( Yii::app()->request instanceof FilterHttpRequest && count(Yii::app()->request->getUrlParams()) > 0 )
    {
      $paramIndex += count(Yii::app()->request->getUrlParams());
      $paramIndex +=1; // префикс
    }

    return $paramIndex;
  }
}