<?php

namespace argilla\modules\gift\components;

use argilla\modules\gift\entity\Promo;
use argilla\modules\gift\entity\PromoGift;
use argilla\modules\gift\models\Gift;
use argilla\modules\gift\models\GiftGroup;
use Arr;
use function foo\func;

class MarketPromo
{
  protected $productIdList = [];

  protected $giftManager;

  public function __construct()
  {
    $this->giftManager = new GiftManager();
  }

  public function setAllowedProductIdList($productIdList)
  {
    $this->productIdList = $productIdList;
  }

  /**
   * @return Promo[]
   */
  public function getPromos(): array
  {
    $promoList = [];

    foreach(GiftGroup::model()->findAllByAttributes(['visible' => 1, 'market_xml' => 1]) as $item)
    {
      $productIdList = $this->giftManager->getProductIdListByGiftGroupIdList([$item->id]);
      $productIdList = array_combine($productIdList, $productIdList);
      if( !($filteredProductIdList = array_intersect($productIdList, $this->productIdList)) )
        continue;

      $filteredProductIdList = array_filter(array_map(function ($productId) {
        return array_search($productId, $this->productIdList);
      }, $productIdList));

      if( !($gifts = $this->getPromoGiftsList($item->id)) )
        continue;

      $promo = new Promo();
      $promo->setId($item->id);
      $promo->setDescription($item->description);
      $promo->setUrl($item->url);
      $promo->setGiftList($gifts);

      foreach($filteredProductIdList as $xmlOfferId)
      {
        $promo->addPurchase($xmlOfferId, 1);
      }

      $promoList[] = $promo;
    }

    return $promoList;
  }

  protected function getPromoGiftsList($giftGroupId)
  {
    $giftIdList = $this->giftManager->getGiftIdListByGiftGroupIdList([$giftGroupId]);

    $daoProduct =  new \DaoProduct();
    $daoProductImage = new \DaoProductImage();

    $gifts = Arr::indexBy($daoProduct->getProductsByAttributes(['visible' => 1, 'id' => $giftIdList]), 'id');
    $images = Arr::indexBy($daoProductImage->getImagesByAttributes(['parent' => array_keys($gifts), 'type' => 'main']), 'parent');

    return array_map(function (array $item) use($images) {
      $gift = new PromoGift();
      $gift->setId($item['id']);
      $gift->setName($item['name']);
      if( $image = Arr::get($images, $item['id']) )
        $gift->setPicture('f/product/'.$image['name']);
      return $gift;
    }, $gifts);
  }

}