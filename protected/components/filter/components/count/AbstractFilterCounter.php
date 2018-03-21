<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\count;

use argilla\filter\components\Filter;
use CDbCriteria;

abstract class AbstractFilterCounter
{
  /**
   * @var CDbCriteria
   */
  protected $actionCriteria;

  /**
   * @var Filter
   */
  protected $filter;

  protected $offset = 0;

  protected $size = 100000;

  public function setActionCriteria(CDbCriteria $actionCriteria)
  {
    $this->actionCriteria = $actionCriteria;
  }

  public function setFilter(Filter $filter)
  {
    $this->filter = $filter;
  }

  public function setOffset($offset)
  {
    $this->offset = $offset;
  }

  public function setSize($size)
  {
    $this->size = $size;
  }

  abstract public function count();

  abstract public function getFilteredCriteria();

  abstract public function getCountList();

  abstract public function getTotalCount();

}