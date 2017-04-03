<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class FilterPagination extends FPagination
{
  public function createPageUrl($controller, $page)
  {
    /**
     * @var FilterHttpRequest $request
     */
    $request = Yii::app()->request;
    if( Yii::app()->request instanceof FilterHttpRequest && !empty($request->getFilterParams()) )
    {
      $params = $request->getFilterParams();
      if( $page > 0 ) // page 0 is the default
        $params[$this->pageVar] = $page + 1;
      else
        unset($params[$this->pageVar]);

      $url = $request->getFilterUrl($params);

      return $url;
    }
    else
      return parent::createPageUrl($controller, $page);
  }
}