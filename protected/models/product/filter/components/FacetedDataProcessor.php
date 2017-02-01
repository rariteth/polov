<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product.filter
 */
class FacetedDataProcessor
{
  /**
   * @var array
   */
  private $facetedData = array();

  /**
   * @var array
   */
  private $totalIds = array();

  /**
   * @var FilterProcessor
   */
  private $processor;

  private $filterAmount;

  public function __construct(FilterProcessor $processor)
  {
    $this->processor = $processor;
    $this->filterAmount = new FilterAmount();
    //$this->filterTools = new FilterTools($processor);
  }

  /**
   * @param integer $elementId
   * @param integer $itemId
   * @param $productId
   */
  public function collect($elementId, $itemId, $productId)
  {
    $itemId = $this->processor->prepare($elementId, $itemId);
    $this->processor->collectSelectedData($elementId, $itemId, $productId);
    $this->filterAmount->increaseDefaultAmount($elementId, $itemId);

    $this->totalIds[$productId] = $productId;
    $this->facetedData[$elementId][$itemId][] = $productId;
  }

  /**
   * @return array
   */
  public function getFilteredIds()
  {
    if( $this->processor->isStateEmpty() )
      return $this->totalIds;

    $this->process();

    return $this->processor->getSelectedIds();
  }

  /**
   * @return array
   */
  public function getAmounts()
  {
    return $this->filterAmount->getAmounts();
  }

  private function process()
  {
    $this->processor->init();

    foreach($this->facetedData as $elementId => $items)
    {
      $this->processor->setSelectedMask($elementId);

      foreach($items as $itemId => $idList)
      {
        $amount = $this->processor->calcAmount($elementId, $itemId, $idList);
        $this->filterAmount->setReplaceAmount($elementId, $itemId, $amount);
      }
    }
  }
}