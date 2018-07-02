<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\catalogExchange\data;

use argilla\ext\reader\Bundle;

class DataManager implements IDataManager
{
  /**
   * @var DataValidator
   */
  private $validator;

  /**
   * @var IFilter[]
   */
  private $filers = [];

  /**
   * @var IHandler[]
   */
  private $handlers = [];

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

  public function createWriterActions(Bundle $bundle)
  {
    $preparedBundle = new Bundle();

    foreach($bundle->getItems() as $item)
    {
      $item = $this->defaultClear($item);

      if( $filteredItem = $this->applyFilters($item) )
      {
        $preparedBundle->addItem($filteredItem);
      }
    }

    $actions = $this->applyHandlers($preparedBundle);

    return $actions;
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

  protected function applyHandlers(Bundle $bundle)
  {
    $actions = [];

    foreach($this->handlers as $handler)
    {
      $actions = array_merge($actions, $handler->handleBundle($bundle));
    }

    return $actions;
  }

  protected function defaultClear($items)
  {
    if( !is_array($items) )
      return $items;

    return array_map(function ($item) {
      return is_array($item) ? $item : $this->validator->clear($item);
    }, $items);
  }
}