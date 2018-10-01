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

  public function getPaginationFilterUrl($filterParams, $pageVar, $page, $paginationParams = [], $alternativeRoute = null)
  {
    if( $alternativeRoute )
      return $this->urlCoder->encode($alternativeRoute, $this->filterKey, $filterParams);

    /** @var FController $controller */
    $controller = Yii::app()->controller;

    $currentRoute = $controller->getCurrentRoute();
    $actionParams = $controller->getActionParams();

    if (!empty($paginationParams))
        $actionParams = array_merge($paginationParams, $actionParams);

    $pageVars = $this->urlCoder->pageVars;

    foreach($pageVars as $pageVarUnset)
      unset($actionParams[$pageVarUnset]);

    $actionParams[$pageVar] = $page;

    $rule = Arr::get(Yii::app()->urlManager->rules, Yii::app()->urlManager->ruleIndex);
    foreach(Arr::get($rule, 'defaultParams', array()) as $key => $value)
    {
      if (Arr::get($actionParams, $key, null, true) == $value)
        unset($actionParams[$key]);
    }

    $route = $controller->createUrl($currentRoute, $actionParams);
    $url = $this->urlCoder->encode($route, $this->filterKey, $filterParams);

    // Для правил пагинации основного товарного FListView, чтобы номер страницы всегда был после фильтра
    if ('page' == $pageVar && preg_match("~^(?P<base>.+/)(?P<page>{$page}/)(?P<filter>{$this->filterKey}/[^\?]+)(?P<query>\?.+$)*~is", $url, $matches))
    {
      $url = Arr::get($matches, 'base', '', true)
        . Arr::get($matches, 'filter', '', true)
        . Arr::get($matches, 'page', '', true)
        . Arr::get($matches, 'query', '', true);
    }

    return $url;
  }

  public function getCurrentPaginationFilterUrl($pageVar, $page, $alternativeRoute = null)
  {
    return $this->getPaginationFilterUrl($this->getUrlParams(), $pageVar, $page, $alternativeRoute);
  }

  public function getUrlParams()
  {
    return $this->urlParams;
  }

  public function getRawRequestUri()
  {
    return $this->rawRequestUri;
  }

  private function redirectToAlias()
  {
    if( !$this->autoRedirectToAlias )
      return;

    Yii::app()->attachEventHandler('onBeforeControllerAction', function (CEvent $applicationEvent) {

      if( Yii::app()->controller->id !== "product" )
      {
        return;
      }

      Yii::app()->controller->attachEventHandler('onBeforeRender', function (CEvent $controllerEvent) {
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

    if ($this->urlCoder->getErrors())
    {
        $request = $this;
        Yii::app()->attachEventHandler('onBeginRequest', function ($event) use ($request)
            {
                // Мы не должны кидать исключения до инициализации обработчика исключений, поэтому через события
                $message = 'Страница не существует';
                if (true === YII_DEBUG)
                {
                    $errors = Arr::flatten($request->urlCoder->getErrors());
                    $errors = array_filter($errors);
                    $message = implode(', ', $errors);
                }
                throw new CHttpException(404, $message);
            });
    }


    $this->rawRequestUri = $this->_requestUri;
    $this->_requestUri = $uri;
    $this->urlParams = $filterParams;
  }

  public function addPageVar($pageVar)
  {
    $this->urlCoder->addPageVar($pageVar);
  }

  public function removePageVar($pageVar)
  {
    $this->urlCoder->removePageVar($pageVar);
  }
}