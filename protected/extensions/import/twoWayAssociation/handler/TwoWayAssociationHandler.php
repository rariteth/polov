<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\import\twoWayAssociation\handler;

use argilla\import\component\IHandler;
use argilla\core\command\ICommand;
use argilla\import\parameter\dto\JsonDto;
use argilla\core\reader\Bundle;
use argilla\import\twoWayAssociation\command\TwoWayAssociate;
use argilla\import\twoWayAssociation\repository\TwoWayAssociationRepository;

use Yii, DaoProduct;

Yii::import('share.components.dao.DaoProduct');

class TwoWayAssociationHandler implements IHandler
{
  /**
   * @var TwoWayAssociationRepository
   */
  private $repository;

  /**
   * @var DaoProduct
   */
  private $daoProduct;

  private $validProductIdList;

  public function __construct()
  {
    $this->repository = new TwoWayAssociationRepository();
    $this->daoProduct = new DaoProduct();
  }

  /**
   * @param Bundle $bundle
   *
   * @return ICommand[]
   */
  public function createCommandList(Bundle $bundle)
  {
    $this->setValidProductIdList($bundle);

    $commands = [];
    /**
     * @var JsonDto[] $items
     */
    $items = $bundle->getItems();
    foreach($items as $item)
    {
      $commands = array_merge($commands, $this->createCommands($item));
    }

    return $commands;
  }

  /**
   * @param JsonDto|\stdClass $item
   *
   * @return array
   */
  private function createCommands(\stdClass $item)
  {
    $commands = [];

    //if( !empty($item->merged->companion) )
      //$commands[] = new TwoWayAssociate($this->repository, $this->filterNotValidProductIdList(array_merge([$item->oboima->oboima_id], $item->merged->companion)), 'companion');

    if( !empty($item->merged->other_color) )
      $commands[] = new TwoWayAssociate($this->repository, $this->filterNotValidProductIdList(array_merge([$item->oboima->oboima_id], $item->merged->other_color)), 'color');

    return $commands;
  }

  private function setValidProductIdList(Bundle $bundle)
  {
    /**
     * @var JsonDto[] $items
     */
    $items = $bundle->getItems();

    $productIdList = [];
    foreach($items as $item)
    {
      $productIdList[$item->merged->oboima_id] = $item->merged->oboima_id;

      if( !empty($item->merged->other_color ))
        foreach($item->merged->other_color as $id)
          $productIdList[$id] = $id;

      if( !empty($item->merged->companion ))
        foreach($item->merged->companion as $id)
          $productIdList[$id] = $id;
    }

    $this->validProductIdList = array_map(function (array $productData) {
      return $productData['id'];
    }, $this->daoProduct->getProductsByAttributes(['id' => $productIdList]));
  }

  private function filterNotValidProductIdList($idList)
  {
    return array_intersect($idList, $this->validProductIdList);
  }
}