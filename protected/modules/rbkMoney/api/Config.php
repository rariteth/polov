<?php
namespace argilla\modules\rbkMoney\api;

class Config
{
  private $apiKey;

  private $shopId;

  public function __construct()
  {
    $this->apiKey = env('RBKMONEY_API_KEY');
    $this->shopId = env('RBKMONEY_SHOP_ID');
  }

  public function getApiKey()
  {
    return $this->apiKey;
  }

  public function getShopIp()
  {
    return $this->shopId;
  }

  /**
   * @return string ^[A-Z]{3}$ Валюта, символьный код согласно ISO 4217.
   */
  public function getCurrency()
  {
    return 'RUB';
  }
}