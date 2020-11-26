<?php

namespace argilla\modules\gift\components;

use argilla\collection\components\CollectionManager;
use argilla\collection\components\FCollection;
use argilla\core\jsonLd\Offer;
use argilla\core\traits\Singleton;
use argilla\modules\gift\models\Gift;
use argilla\modules\gift\models\GiftGroup;
use function foo\func;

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
      /**@var \ProductOffer $offer */
      $productIdList[$offer->product_id] = $offer->product_id;
    }

    $giftIdList = array_unique(array_merge(
      $this->getGiftIdListByProductIdList($productIdList),
      $this->getGiftIdListByProductIdListThroughGroups($productIdList, $collectionManager->getSumTotal())
    ));

    return $this->createDataProvider($giftIdList);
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

    return $this->getGiftIdListByGiftGroupIdList($giftGroupIdList);;
  }

  /**
   * @param $productIdList
   * @param int $currentSum
   *
   * @return GiftGroup[]
   */
  protected function getGroupList($productIdList, $currentSum = 0): array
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

    $giftGroupCriteria = new \CDbCriteria();
    $giftGroupCriteria->addInCondition('id', $giftGroupIdList);
    if( $currentSum > 0 )
      $giftGroupCriteria->addCondition('min_order_sum <= '.floatval($currentSum));
    else
      $giftGroupCriteria->addCondition('min_order_sum = 0');
    $giftGroupCriteria->compare('visible', 1);

    return GiftGroup::model()->findAll($giftGroupCriteria);
  }

  protected function getGiftIdListByGiftGroupIdList($giftGroupIdList)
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
}