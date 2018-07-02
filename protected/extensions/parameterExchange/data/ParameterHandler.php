<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\parameterExchange\data;

use argilla\catalog\dto\ProductParameterName;
use argilla\ext\catalogExchange\data\IHandler;
use argilla\ext\parameterExchange\dto\JsonDto;
use argilla\ext\reader\Bundle;

class ParameterHandler implements IHandler
{
  private $storage;

  public function __construct()
  {
    $this->storage = new ParameterStorage();
  }

  public function handleBundle(Bundle $bundle)
  {
    $productIdList = $this->createProductIdList($bundle);
    $this->storage->fillParameters($productIdList);
    $parameterNameList = [];

    /**
     * @var JsonDto[] $items
     */
    $items = $bundle->getItems();
    foreach($items as $item)
    {
      $productId = $item->oboima->oboima_id;
      $parameterName = $this->getParameterNameList($item);
      $this->storage->createNewParameters($productId, $parameterName);
      $parameterNameList[] = $parameterName;
    }

    return [];
  }

  private function createProductIdList(Bundle $bundle)
  {
    /**
     * @var JsonDto[] $items
     */
    $items = $bundle->getItems();

    $productIdList = [];
    foreach($items as $item)
    {
      $productIdList[$item->merged->oboima_id] = $item->merged->oboima_id;
    }

    return $productIdList;
  }

  /**
   * @param JsonDto $item
   *
   * @return ProductParameterName[]
   */
  private function getParameterNameList($item)
  {
    $parameterNameList = [];

    if( isset($item->merged->room) )
      $parameterNameList[] = $this->createParameterNameList($item->merged->room, 'room');

    if( isset($item->merged->images_inter) )
      $parameterNameList[] = $this->createParameterNameList($item->merged->images_inter, 'images_inter');

    if( isset($item->merged->picture) )
      $parameterNameList[] = $this->createParameterNameList($item->merged->picture, 'picture');

    if( isset($item->merged->vid) )
      $parameterNameList[] = $this->createParameterNameList($item->merged->vid, 'vid');

    if( isset($item->merged->color) )
      $parameterNameList[] = $this->createParameterNameList($item->merged->color, 'color');

    if( isset($item->merged->old_color) )
      $parameterNameList[] = $this->createParameterNameList($item->merged->old_color, 'old_color');

    if( isset($item->merged->basis) )
      $parameterNameList[] = $this->createParameterNameList($item->merged->basis, 'basis');

    if( isset($item->merged->coating) )
      $parameterNameList[] = $this->createParameterNameList($item->merged->coating, 'coating');

    return $parameterNameList;
  }

  private function createParameterNameList($value, $syncId)
  {
    $productParameterName = $this->storage->getParameterNameBySyncId($syncId);
    // При такой схеме нужно будет удалять мусор из параметров, если что то поменяется
    $productParameterName->type = is_array($value) ? ProductParameterName::CHECKBOX : ProductParameterName::TYPE;
    $this->storage->fillVariant($value, $productParameterName);

    return $productParameterName;
  }
}