<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\data\domain;

use argilla\catalog\dto\Collection;
use argilla\ext\catalogExchange\data\DataValidator;
use argilla\ext\catalogExchange\data\IHandler;
use argilla\ext\catalogExchange\repository\StructureRepository;
use argilla\ext\catalogExchange\writer\actionScope\ActionScope;
use argilla\ext\catalogExchange\writer\domain\StructureWriterAction;
use argilla\ext\reader\Bundle;

class CollectionHandler implements IHandler
{
  /**
   * @var StructureRepository
   */
  protected $repository;

  /**
   * @var Collection[]
   */
  protected $collections;

  /**
   * @var DataValidator
   */
  protected $validator;

  public function __construct()
  {
    $this->repository = new StructureRepository();
    $this->validator = new DataValidator();
  }

  public function handleBundle(Bundle $bundle)
  {
    $this->fillCollections($bundle);
    return $this->createWriterActions($bundle);
  }

  private function createWriterActions(Bundle $bundle)
  {
    $actions = [];

    $action = $this->createUpdateAction($bundle);
    if( !$action->isEmpty() )
    $actions[] = $action;

    return $actions;
  }

  protected function createUpdateAction(Bundle $bundle)
  {
    $action = new ActionScope(ActionScope::TYPE_UPDATE, StructureWriterAction::class);

    foreach($bundle->getItems() as $item)
    {
      $syncId = $this->validator->clear($item[0]);
      if( !isset($this->collections[$syncId]))
        continue;

      $collection = $this->collections[$syncId];
      $collection->warehouseUse = $this->validator->int($item[3]); // 3 Поддержка по складу
      $collection->deliveryTime = $this->validator->clear($item[4]); // 4 Срок поставки
      $collection->visible = $this->validator->int($item[5]); // 5 Опубликовано
        // 7 Снято с производства
        // 8 Не отображать цены на сайте
      $action->addItem($collection);
    }

    return $action;
  }

  private function getCollectionSyncIdList(Bundle $bundle)
  {
    return array_map(function (array $row) {
      return $this->validator->clear($row[0]);
    }, $bundle->getItems());
  }

  private function fillCollections(Bundle $bundle)
  {
    $syncIdList = $this->getCollectionSyncIdList($bundle);

    $collections = $this->repository->getStructureAllByAttributes('collection', ['sync_id' => $syncIdList]);
    $this->collections = [];
    array_walk($collections, function(Collection $collection) {
      $this->collections[$collection->syncId] = $collection;
    });
  }
}