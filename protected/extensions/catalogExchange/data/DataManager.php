<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\catalogExchange\data;

use argilla\ext\reader\Bundle;
use argilla\ext\reader\BundleList;

class DataManager implements IDataManager
{
  /**
   * @var DataValidator
   */
  private $validator;

  /**
   * @var IFilter[]
   */
  private $filers;

  /**
   * @var IHandler[]
   */
  private $handlers;

  public function __construct()
  {
    $this->validator = new DataValidator();
  }

  public function addFilter(IFilter $filter)
  {
    $this->filers[] = $filter;
  }

  public function addHandler(IHandler $handler)
  {
    $this->handlers[] = $handler;
  }

  public function prepareItems(Bundle $bundle)
  {
    $preparedBundle = new Bundle();

    foreach($bundle->getItems() as $item)
    {
      $item = $this->defaultClear($item);

      if( $filteredItem = $this->applyFilters($item) )
      {
        $result = $this->applyHandlers($filteredItem);
        if( $result instanceof BundleList)
        {
          foreach($result->getAll() as $bundle)
          {
            $preparedBundle->addItem($bundle);
          }
        }
        else
        {
          $preparedBundle->addItem($result);
        }
      }
    }

    return $preparedBundle;
  }

  protected function applyFilters($item)
  {
    foreach($this->filers as $filer)
    {
      if( !is_null($item) )
        $item = $filer->filterItem($item);
    }

    return $item;
  }

  protected function applyHandlers($item)
  {
    $bundleList = new BundleList();

    foreach($this->handlers as $handler)
    {
      if( $prepared = $handler->handle($item) )
        $bundleList->addBundle($prepared);
    }

    if( $bundleList->count() == 0 )
      return null;


    return $bundleList;
  }

  protected function defaultClear($items)
  {
   return array_map(function($item) {
      return is_array($item) ? $item : $this->validator->clear($item);
    }, $items);
  }
}