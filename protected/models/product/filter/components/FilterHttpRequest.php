<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.models.product.filter.components.UrlFilterCoder');
Yii::import('frontend.models.product.filter.components.UrlFilterCoderWithAlias');
/**
 * Class FilterHttpRequest
 */
class FilterHttpRequest extends CHttpRequest
{
  public $filterKey = 'f';

  protected $_requestUri;

  /**
   * @var UrlFilterCoder
   */
  protected $urlCoder;

  protected $filterParams = [];

  public function init()
  {
    $this->urlCoder = new UrlFilterCoderWithAlias();
    $this->replaceFilterData();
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
    $url = $this->getFilterUrl($this->getFilterParams());
    if( !$absolutely )
      return $url;

    return $this->getHostInfo().$url;
    //return parent::getRequestUri();
  }

  public function getFilterUrl($params)
  {
    return $this->urlCoder->encode(Yii::app()->controller->getCurrentUrl(), $this->filterKey, $params);
  }

  public function getFilterParams()
  {
    return $this->filterParams;
  }

  private function replaceFilterData()
  {
    list($uri, $filterParams) = $this->urlCoder->decode($this->getRequestUri(), $this->filterKey);

    $this->_requestUri = $uri;
    $this->filterParams = $filterParams;
  }
}