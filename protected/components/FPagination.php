<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.components
 */
class FPagination extends CPagination
{
  public $defaultPage = 1;

  /** @var bool Не выводить 404 если нет записей только для первой страницы*/
  public $allowShowEmptyPage = false;

  private $_currentPage;

  /**
   * @param bool $recalculate
   *
   * @return int
   * @throws CHttpException
   */
  public function getCurrentPage($recalculate = true)
  {
    if( $this->_currentPage === null || $recalculate )
    {
      if( isset($_GET[$this->pageVar]) )
      {
        $this->_currentPage = (int)$_GET[$this->pageVar] - 1;

        $this->checkDefaultPagination($this->_currentPage + 1);

        if( $this->validateCurrentPage && ($this->allowShowEmptyPage ? $this->_currentPage > 1 : true) )
        {
          $pageCount = $this->getPageCount();
          if( $this->_currentPage >= $pageCount )
          {
            $this->throwException('Номер страницы больше максимальной');
          }
        }

        if( $this->_currentPage < 0 )
        {
          $this->throwException('Номер страницы не определен');
        }
      }
      else
        $this->_currentPage = 0;
    }
    return $this->_currentPage;
  }

  /**
   * @param integer $value
   */
  public function setCurrentPage($value)
  {
    $this->_currentPage   = $value;
    $_GET[$this->pageVar] = $value + 1;
  }

  /**
   * @param $currentPage
   */
  public function checkDefaultPagination($currentPage)
  {
    $defaultPage = Arr::get(Yii::app()->urlManager->rule->defaultParams, 'page');
    if( Yii::app()->urlManager->rule->createWithDefault && isset($defaultPage) )
      return;

    $params = Yii::app()->urlManager->defaultParams;

    if( $currentPage == $this->defaultPage && !isset($params[$this->pageVar]) )
    {
      $get   = $_GET;
      $route = Yii::app()->controller->route;
      unset($get[$this->pageVar]);

      $redirect = Yii::app()->controller->createUrl($route, $get);
      Yii::app()->controller->redirect($redirect, 301);
    }
  }

  public function createPageUrl($controller, $page)
  {
    if( Yii::app()->filter->isTypeUrl() && !empty(Yii::app()->filter->getRequest()->getUrlParams())  )
    {
      $request = Yii::app()->filter->getRequest();

      $params = $request->getUrlParams();
      if( $page > 0 ) // page 0 is the default
        $params[$this->pageVar] = $page + 1;
      else
        unset($params[$this->pageVar]);

      $url = $request->getFilterUrl($params);

      return $url;
    }

    return parent::createPageUrl($controller, $page);
  }

  protected function throwException($message = null)
  {
     throw new ErrorFilterException(404, $message, 500);
  }
}