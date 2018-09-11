<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\collection\handler;

use argilla\catalog\dto\Collection;
use argilla\import\product\command\UpdateStructure;
use argilla\import\component\data\DataValidator;
use argilla\import\component\IHandler;
use argilla\import\product\repository\StructureRepository;
use argilla\core\reader\Bundle;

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

  public function createCommandList(Bundle $bundle)
  {
    $this->fillCollections($bundle);
    return [
      $this->createUpdateCommand($bundle)
    ];
  }

  protected function createUpdateCommand(Bundle $bundle)
  {
    return new UpdateStructure($this->repository, $this->collectionListGenerator($bundle));
  }

  protected function collectionListGenerator(Bundle $bundle)
  {
    foreach($bundle->getItems() as $item)
    {
      $syncId = $this->validator->prepareCollectionSyncId($item[0]);
      if( !isset($this->collections[$syncId]))
        continue;

      $collection = $this->collections[$syncId];
      $collection->dump = $this->validator->int($item[3]); // 3 Поддержка по складу (Наличие)
      $collection->deliveryTime = $this->validator->clear($item[4]); // 4 Срок поставки
      $collection->visible = $this->validator->int($item[5]); // 5 Опубликовано
      $collection->withoutProducts = $this->validator->int($item[6]); // nevhodit
      $collection->discontinued = $this->validator->int($item[7]); // 7 Снято с производства
      $collection->hidePrices = $this->validator->int($item[8]); // 8 Не отображать цены на сайте

      yield $collection;
    }
  }

  private function getCollectionSyncIdList(Bundle $bundle)
  {
    return array_map(function (array $row) {
      return $this->validator->prepareCollectionSyncId($row[0]);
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