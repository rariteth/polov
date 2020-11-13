<?php
namespace argilla\modules\offerGenerator;

use argilla\core\buffer\Buffer;
use argilla\modules\remainder\RemainderConfig;
use Yii, SqlIterator, DateTime;

Yii::import('share.components.SqlIterator');

class OfferGeneratorByRemainders
{
  private $offersBuffer;

  /** @var OfferRepository */
  private $repository;

  public function __construct(OfferRepository $repository)
  {
    $this->repository = $repository;
    $this->offersBuffer = new Buffer(100);
    $this->offersBuffer->setOnFullEventHandler(function (array $offers){
      $this->repository->saveOffers($offers);
    });
  }

  public function generate()
  {
    $iterator = $this->createIterator();

    $iterator->attachEventHandler('onFetchData', function(\CEvent $event) {
      $this->processPartData($event->params['keys'], $event->sender);
    });

    $iterator->walk();
  }

  public function clearOffersWithoutRemainders()
  {
    $sql = 'DELETE o FROM `'.env('DB_NAME').'`.`{{product_offer}}` as o LEFT OUTER JOIN `'.env('REMINDER_DB_NAME').'`.`{{remainder}}` as r ON r.offer_sync_id = o.sync_id
      WHERE r.offer_sync_id is NULL';

    Yii::app()->db->schema->commandBuilder->createSqlCommand($sql)->execute();
  }

  private function processPartData($syncIdList, SqlIterator $iterator)
  {
    $nameList = $this->getNameList($this->getProductIdList($iterator));

    foreach($iterator->getDataProvider()->getData() as $offerData)
    {
      if( !isset($nameList[$offerData['product_sync_id']]) ) // фильтруем ссылки на удаленные продукты
        continue;

      $offer = $this->createOffer($offerData, $nameList[$offerData['product_sync_id']]);

      $this->offersBuffer->add($offer);
    }

    $this->offersBuffer->raiseEventOnFull();
  }

  private function getNameList($productIdList)
  {
    $nameList = [];

    foreach($this->repository->getProductsByIdList($productIdList) as $productData)
    {
      $nameList[$productData['id']] = $productData['name'];
    }
    return $nameList;
  }

  private function getProductIdList(SqlIterator $iterator)
  {
    $productIdList = [];
    foreach($iterator->getDataProvider()->getData() as $datum)
    {
      $productIdList[$datum['product_sync_id']] = $datum['product_sync_id'];
    }

    return $productIdList;
  }

  private function createIterator()
  {
    $criteria = new \CDbCriteria();

    //test data
    //$criteria->compare('product_sync_id', 100520);

    $iterator = new SqlIterator($criteria, '{{remainder}}', 1000, RemainderConfig::getInstance()->getDbConnection());
    $iterator->primaryKey = 'offer_sync_id';

    return $iterator;
  }

  private function createOffer(array $offerData, $name)
  {
    $offer = new OfferDto();
    $offer->productId = $offerData['product_sync_id'];
    $offer->syncId = $offerData['offer_sync_id'];

    if( !empty($offerData['price']) )
      $offer->price = $offerData['price'];
    $offer->name = $name;
    $offer->visible = 1;

    $offer->parameters = [];

    return $offer;
  }
}