<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @link http://help.yandex.ru/webmaster/?id=1111858#canonical
 */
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
    if( is_null($this->canonicalUrl) )
    {
      $this->canonicalUrl = $this->createUrl();
    }

    return $this->canonicalUrl;
  }

  public function setUrl($canonicalUrl)
  {
    $this->canonicalUrl = $canonicalUrl;
  }

  protected function createUrl()
  {
    $request = Yii::app()->request;
    $path = Utils::normalizeUrl('/'.CHtml::encode($request->getPathInfo()));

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

    foreach($patternData as $paramIndex => $string)
    {
      if( strpos($string, '<page>') !== false )
        return $paramIndex;
    }

    return null;
  }
}