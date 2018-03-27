<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\facet;

class FilterAmount
{
  /**
   * @var array
   */
  protected $amounts;

  /**
   * @return array
   */
  public function getAmounts()
  {
    return $this->amounts;
  }

  /**
   * @param $elementId
   * @param $itemId
   */
  public function increaseDefaultAmount($elementId, $itemId)
  {
    if( !isset($this->amounts[$elementId]) )
      $this->amounts[$elementId] = array();

    if( !isset($this->amounts[$elementId][$itemId]) )
      $this->amounts[$elementId][$itemId] = 0;

    $this->amounts[$elementId][$itemId]++;
  }

  /**
   * @param string $elementId
   * @param string $itemId
   * @param integer $amount
   */
  public function setReplaceAmount($elementId, $itemId, $amount)
  {
    if( isset($this->amounts[$elementId][$itemId]) )
    {
      $this->amounts[$elementId][$itemId] = $amount;
    }
  }
}