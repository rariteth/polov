<?php

namespace argilla\modules\gift\entity;

/**
 * Class Promo
 * @link https://yandex.ru/support/partnermarket/elements/promo-gift.html
 */
class Promo
{
  protected $id;

  protected $type = 'gift with purchase';

  protected $description;

  protected $url;

  protected $purchaseList =[];

  protected $giftList = [];

  /**
   * @return mixed
   */
  public function getId()
  {
    return $this->id;
  }

  /**
   * @param mixed $id
   */
  public function setId($id): void
  {
    $this->id = $id;
  }

  /**
   * @return mixed
   */
  public function getType()
  {
    return $this->type;
  }

  /**
   * @param mixed $type
   */
  public function setType($type): void
  {
    $this->type = $type;
  }

  /**
   * @return mixed
   */
  public function getDescription()
  {
    return $this->description;
  }

  /**
   * @param mixed $description
   */
  public function setDescription($description): void
  {
    $this->description = $description;
  }

  /**
   * @return mixed
   */
  public function getUrl()
  {
    return $this->url;
  }

  /**
   * @param mixed $url
   */
  public function setUrl($url): void
  {
    $this->url = $url;
  }

  /**
   * @return PromoPurchase[]
   */
  public function getPurchaseList(): array
  {
    return $this->purchaseList;
  }

  public function addPurchase($purchaseId, $quantity): void
  {
    $pp = new PromoPurchase();
    $pp->setId($purchaseId);
    $pp->setQuantity($quantity);
    $this->purchaseList[] = $pp;
  }

  /**
   * @return PromoGift[]
   */
  public function getGiftList(): array
  {
    return $this->giftList;
  }

  /**
   * @param PromoGift[] $giftList
   */
  public function setGiftList(array $giftList): void
  {
    $this->giftList = $giftList;
  }
}