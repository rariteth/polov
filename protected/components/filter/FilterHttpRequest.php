<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\filter\components\url\UrlFilterCoder;
use argilla\filter\components\url\UrlFilterCoderWithAlias;

Yii::import('frontend.models.product.filter.components.UrlFilterCoder');
Yii::import('frontend.models.product.filter.components.UrlFilterCoderWithAlias');

/**
 * Class FilterHttpRequest
 */
class FilterHttpRequest extends CHttpRequest
{
  public $filterKey = 'f';

  /**
   * @var bool Если есть alias, то на него будет производится редирект
   */
  public $autoRedirectToAlias = false;

  /** @var \argilla\core\arr\ArraySortInterface */
  public $sortClass;

  protected $_requestUri;

  protected $rawRequestUri;

  /**
   * @var UrlFilterCoder
   */
  protected $urlCoder;

  protected $urlParams = [];

  public function init()
  {
    $this->urlCoder = new UrlFilterCoderWithAlias();
    if( !empty($this->sortClass) )
      $this->urlCoder->setSortClass(new $this->sortClass);

    $this->replaceFilterData();
    $this->redirectToAlias();
    parent::init();
  }

  public function getRequestUri()
  {
    if( is_null($this->_requestUri) )
      $this->_requestUri = parent::getRequestUri();

    return $this->_requestUri;
  }

  public function getCurrentFilterUrl($absolutely = false)
  {
    $url = $this->getFilterUrl($this->getUrlParams());
    if( !$absolutely )
      return $url;

    return $this->getHostInfo().$url;
  }

  public function getFilterUrl($params, $alternativeRoute = null)
  {
    $route = empty($alternativeRoute) ? Yii::app()->controller->getCurrentUrl() : $alternativeRoute;

    return $this->urlCoder->encode($route, $this->filterKey, $params);
  }

  public function getUrlParams()
  {
    return $this->urlParams;
  }

  public function getRawRequestUri()
  {
    return $this->rawRequestUri;
  }

  /**
   * Создает шаблон ссылки с 1 -м значением для замены (используется в js)
   * @param \argilla\filter\components\Filter $filter
   * @param $filterElementKey
   * @param string $replaceKey
   *
   * @return string
   */
  public function createUrlTemplate(\argilla\filter\components\Filter $filter, $filterElementKey, $replaceKey = '%')
  {
    /**
     * @var \FilterHttpRequest $request
     */
    $request = \Yii::app()->request;
    $params = $filter->getState()->toArray();

    if( isset($params[$filterElementKey]) )
      unset($params[$filterElementKey]);

    $params[$filterElementKey] = $replaceKey;
    $urlTemplate = $request->getFilterUrl($params);

    return $urlTemplate;
  }

  private function redirectToAlias()
  {
    if( !$this->autoRedirectToAlias )
      return;

    Yii::app()->attachEventHandler('onBeforeControllerAction', function(CEvent $applicationEvent) {

      if( Yii::app()->controller->id !== "product")
      {
        return;
      }

      Yii::app()->controller->attachEventHandler('onBeforeRender', function(CEvent $controllerEvent) {
        $filterUrl = $this->getCurrentFilterUrl();
        $page = Arr::get(Yii::app()->controller->getActionParams(false), 'page');
        $rawUrlWithoutPagination = preg_replace('/(.*)\/'.$page.'\/$/', '$1/', $this->getRawRequestUri());

        if( $rawUrlWithoutPagination != $filterUrl )
        {
          $this->redirect($filterUrl, true, 301);
        }
      });

    });
  }

  private function replaceFilterData()
  {
    list($uri, $filterParams) = $this->urlCoder->decode($this->getRequestUri(), $this->filterKey);

    $this->rawRequestUri = $this->_requestUri;
    $this->_requestUri = $uri;
    $this->urlParams = $filterParams;
  }
}