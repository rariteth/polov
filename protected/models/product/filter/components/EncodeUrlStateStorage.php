<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.models.product.filter.components.InterfaceStateStorage');

class EncodeUrlStateStorage implements InterfaceStateStorage
{
  protected $filterKey;

  protected $structureDependents;

  public function setStructureDependents($structureDependents)
  {
    $this->structureDependents = $structureDependents;
  }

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
      $state = $this->stateEncode($request->getFilterParams());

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

  protected function stateEncode($data)
  {
    return $data;
  }
}