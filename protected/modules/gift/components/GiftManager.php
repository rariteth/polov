<?php

namespace argilla\modules\gift\components;

use Yii;
use argilla\collection\components\CollectionManager;
use argilla\core\db\Transaction;
use argilla\core\traits\Singleton;
use argilla\modules\gift\models\Gift;
use argilla\modules\gift\models\GiftGroup;
use SqlIterator;

Yii::import('share.components.SqlIterator');

/**
 * Class GiftManager
 * @method static self getInstance()
 */
class GiftManager
{
  use Singleton;

  protected $dao;

  public function __construct()
  {
    $this->dao = new \DaoAssociation();
  }

  public function getGiftsDataProviderByProductId($productId): \CDataProvider
  {
    $giftIdList = array_unique(array_merge(
      $this->getGiftIdListByProductIdList([$productId]),
      $this->getGiftIdListByProductIdListThroughGroups([$productId], 0)
    ));

    return $this->createDataProvider($giftIdList);
  }

  public function getGiftsDataProviderByCollection(CollectionManager $collectionManager): \CDataProvider
  {
    $productIdList = [];

    foreach($collectionManager->getCollection() as $offer)
    {
      if($offer instanceof \ProductOffer)
        $productId = $offer->product_id;
      else
        $productId = $offer->id;

      /**@var \ProductOffer $offer */
      $productIdList[$productId] = $productId;
    }

    $giftIdList = array_unique(array_merge(
      $this->getGiftIdListByProductIdList($productIdList),
      $this->getGiftIdListByProductIdListThroughGroups($productIdList, $collectionManager->getSumTotal()),
      $this->getGiftIdListByProductIdListThroughGroups($productIdList, 0)
    ));

    return $this->createDataProvider($giftIdList);
  }

  public function updateHasGiftFlag()
  {
    Transaction::getInstance()->beginTransaction();
    try
    {
      $this->resetHasGift();

      //Прямая привязка по продуктам
      $productCriteria = new \CDbCriteria();
      $productCriteria->select = 'src_id';
      $productCriteria->addColumnCondition([
        'src_frontend' => 'Product',
        'dst_frontend' => Gift::class,
      ]);

      $productsIdList = array_map(function ($item) {
        return $item['src_id'];
      }, $this->dao->getAssociationsByCriteria($productCriteria));

      $this->setHasGift($productsIdList);

      //Привязка через группы
      $giftsIdList = array_map(function (GiftGroup $item) {
        return $item->id;
      }, $this->getGiftGroupList([],0));

      $criteria = new \CDbCriteria();
      $criteria->select = 'dst_id';
      $criteria->distinct = true;
      $criteria->addColumnCondition([
        'src_frontend' => GiftGroup::class,
        'dst_frontend' => 'Product',
      ]);
      $criteria->addInCondition('src_id', $giftsIdList);

      $iterator = new SqlIterator($criteria, '{{association}}', 1000);
      $iterator->primaryKey = 'dst_id';
      $iterator->attachEventHandler('onFetchData', function (\CEvent $event) {
        $keys = $event->params['keys'];
        $this->setHasGift($keys);
      });
      $iterator->walk();

      Transaction::getInstance()->commitTransaction();
    }
    catch(\Throwable $throwable)
    {
      Transaction::getInstance()->rollbackTransaction();
    }
  }

  protected function setHasGift($productsIdList)
  {
    if( empty($productsIdList) )
      return;
    $updateCriteria = new \CDbCriteria();
    \SqlHelper::setFastInCondition($updateCriteria, 'id', $productsIdList, \SqlHelper::INT_TYPE);
    $daoProduct = new \DaoCommon('{{product}}');
    $daoProduct->updateByCriteria(['has_gift' => 1], $updateCriteria);
  }

  protected function resetHasGift()
  {
    $updateCriteria = new \CDbCriteria();
    $updateCriteria->compare('has_gift', 1);

    $daoProduct = new \DaoCommon('{{product}}');
    $daoProduct->updateByCriteria(['has_gift' => 0], $updateCriteria);
  }

  protected function createDataProvider($productIdList): \CDataProvider
  {
    $pdf = new \ProductListFactory();
    $dataProvider = $pdf->createProductListByIdList($productIdList)->getDataProvider();
    $dataProvider->pagination = false;
    return $dataProvider;
  }

  protected function getGiftIdListByProductIdList($productIdList)
  {
    $criteria = new \CDbCriteria();
    $criteria->select = 'dst_id';
    $criteria->addColumnCondition([
      'src_frontend' => 'Product',
      'dst_frontend' => Gift::class,
    ]);
    $criteria->addInCondition('src_id', $productIdList);

    $data = $this->dao->getAssociationsByCriteria($criteria);

    return array_map(function ($item) {
      return $item['dst_id'];
    }, $data);
  }

  protected function getGiftIdListByProductIdListThroughGroups($productIdList, $currentSum = 0)
  {
    $giftGroupList = $this->getGroupList($productIdList, $currentSum);
    if( empty($giftGroupList) )
      return [];

    $giftGroupIdList= array_map(function (GiftGroup $giftGroup) {
      return $giftGroup->id;
    }, $giftGroupList);

    return $this->getGiftIdListByGiftGroupIdList($giftGroupIdList);
  }


  /**
   * @param $productIdList
   * @param int $currentSum
   *
   * @return GiftGroup[]
   */
  protected function getGroupList($productIdList, $currentSum = 0): array
  {
    $giftGroupIdList = $this->getGroupIdListWithAssociation($productIdList);

    $allGroups = $this->getGiftGroupList([], $currentSum);
    $allIdList = array_map(function (GiftGroup $giftGroup) {
      return $giftGroup->id;
    }, $allGroups);

    //$giftGroupIdList = array_merge($giftGroupIdList, $this->getGroupIdListWithOutAssociation($allIdList));

    return array_filter($allGroups, function (GiftGroup $giftGroup) use ($giftGroupIdList) {
      if($giftGroup->for_all_products)
        return true;
      return array_search($giftGroup->id, $giftGroupIdList) !== false;
    });
  }

  protected function getGroupIdListWithAssociation($productIdList)
  {
    $criteria = new \CDbCriteria();
    $criteria->select = 'src_id';
    $criteria->addColumnCondition([
      'src_frontend' => GiftGroup::class,
      'dst_frontend' => 'Product',
    ]);

    $criteria->addInCondition('dst_id', $productIdList);

    $data = $this->dao->getAssociationsByCriteria($criteria);
    $giftGroupIdList = array_map(function ($item) {
      return $item['src_id'];
    }, $data);

    return $giftGroupIdList;
  }

  /**
   * Выбираем группы которые не привязанные ни к одному товару, значит они будт действовать для всех
   * @param $allGiftGroupIdList
   *
   * @return array
   */
  protected function getGroupIdListWithOutAssociation($allGiftGroupIdList)
  {
    $criteria = new \CDbCriteria();
    $criteria->select = 'src_id';
    $criteria->addColumnCondition([
      'src_frontend' => GiftGroup::class,
      'dst_frontend' => 'Product',
    ]);

    $criteria->addInCondition('src_id', $allGiftGroupIdList);

    $data = $this->dao->getAssociationsByCriteria($criteria);
    $giftGroupIdList = array_map(function ($item) {
      return $item['src_id'];
    }, $data);

    return array_diff($allGiftGroupIdList, $giftGroupIdList);
  }

  /**
   * @param $giftGroupIdList
   * @param $currentSum
   *
   * @return GiftGroup[]
   */
  protected function getGiftGroupList($giftGroupIdList, $currentSum): array
  {
    $giftGroupCriteria = new \CDbCriteria();
    if( !empty($giftGroupIdList) )
      $giftGroupCriteria->addInCondition('id', $giftGroupIdList);
    if( $currentSum > 0 )
      $giftGroupCriteria->addCondition('min_order_sum <= '.floatval($currentSum));
    else
      $giftGroupCriteria->addCondition('min_order_sum = 0');
    $giftGroupCriteria->compare('visible', 1);

    return GiftGroup::model()->findAll($giftGroupCriteria);
  }

  public function getGiftIdListByGiftGroupIdList($giftGroupIdList)
  {
    $criteria = new \CDbCriteria();
    $criteria->select = 'dst_id';
    $criteria->addColumnCondition([
      'src_frontend' => GiftGroup::class,
      'dst_frontend' => Gift::class,
    ]);
    $criteria->addInCondition('src_id', $giftGroupIdList);

    $data = $this->dao->getAssociationsByCriteria($criteria);

    return array_map(function ($item) {
      return $item['dst_id'];
    }, $data);
  }

  public function getProductIdListByGiftGroupIdList($giftGroupIdList)
  {
    $criteria = new \CDbCriteria();
    $criteria->select = 'dst_id';
    $criteria->addColumnCondition([
      'src_frontend' => GiftGroup::class,
      'dst_frontend' => \Product::class,
    ]);
    $criteria->addInCondition('src_id', $giftGroupIdList);

    $data = $this->dao->getAssociationsByCriteria($criteria);

    return array_map(function ($item) {
      return $item['dst_id'];
    }, $data);
  }
}