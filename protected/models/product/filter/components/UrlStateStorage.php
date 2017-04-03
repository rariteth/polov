<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class UrlStateStorage implements InterfaceStateStorage
{
  protected $filterKey;

  public function setFilterKey($filterKey)
  {
    $this->filterKey = $filterKey;
  }

  public function getState()
  {
    /**
     * @var FilterHttpRequest $request
     */
    $request = Yii::app()->request;

    if( $request instanceof FilterHttpRequest )
    {
      $state = $request->getFilterParams();
    }
    else
    {
      $state = $request->getParam($this->filterKey, []);
    }

    return $state;
  }

  public function setState($state)
  {

  }
}