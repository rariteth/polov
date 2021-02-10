<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\modules\productExportImport\components;

use argilla\core\command\ICommand;
use argilla\core\reader\Bundle;
use argilla\import\component\data\DataValidator;
use argilla\import\component\IHandler;
use argilla\import\component\IFilter;

class DataManager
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


  public function process($iterator)
  {
    foreach($iterator as $item)
    {
      $e = 4;
    }

/*    $preparedBundle = new Bundle();

    foreach($bundle->getItems() as $item)
    {
      $item = $this->defaultClear($item);

      if( $filteredItem = $this->applyFilters($item) )
      {
        $preparedBundle->addItem($filteredItem);
      }
    }

    return $this->applyHandlers($preparedBundle);*/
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

  /**
   * @param Bundle $bundle
   *
   * @return ICommand[]
   */
  protected function applyHandlers(Bundle $bundle)
  {
    $commandList = [];

    foreach($this->handlers as $handler)
    {
      $commandList = array_merge($commandList, $handler->createCommandList($bundle));
    }

    return $commandList;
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