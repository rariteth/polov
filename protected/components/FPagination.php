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

  public $excludeFilterParams = [];

  private $_currentPage;

  public function __construct($itemCount = 0)
  {
      parent::__construct($itemCount);

      $this->setPageVar($this->pageVar);
  }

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

        if( $this->validateCurrentPage )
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

  public function getPageVar()
  {
      return $this->pageVar;
  }

  public function setPageVar($pageVar)
  {
      $request = Yii::app()->request;

      if ($pageVar != $this->pageVar)
      {
          if ($request instanceof FilterHttpRequest)
              $request->removePageVar($this->pageVar);

          $this->pageVar = $pageVar;
      }

      if ($request instanceof FilterHttpRequest)
          $request->addPageVar($this->pageVar);
  }

    public function createPageUrl($controller, $page)
    {
        $request = Yii::app()->request;

        if ($request instanceof FilterHttpRequest)
        {
            if (empty($this->excludeFilterParams))
                $filterUrl = $request->getCurrentPaginationFilterUrl($this->pageVar, $page+1);
            else
            {
                $params = [];
                foreach ($request->getUrlParams() as $param => $value)
                {
                    if (!in_array($param, $this->excludeFilterParams))
                        $params[$param] = $value;
                }
                $filterUrl = $request->getPaginationFilterUrl($params, $this->pageVar, $page+1);
            }

            return $filterUrl;
        }

        return parent::createPageUrl($controller, $page);
    }

  /**
   * @param $currentPage
   */
  public function checkDefaultPagination($currentPage)
  {
    $defaultPage = Arr::get(Yii::app()->urlManager->rule->defaultParams, $this->pageVar);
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

  protected function throwException($message = null)
  {
     throw new ErrorFilterException(404, $message, 500);
  }
}