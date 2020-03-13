<?php
namespace argilla\modules\qiwi;

class Config
{
  private $apiKey;

  private $siteId;

  private $useHold;

  public function __construct()
  {
    $this->apiKey = env('QIWI_TOKEN');
    $this->siteId = env('QIWI_SITE_ID');
    $this->useHold = env('QIWI_USE_HOLD', false);
  }

  public function getApiKey()
  {
    return $this->apiKey;
  }

  public function getSiteId()
  {
    return $this->siteId;
  }

  public function setApiKey($apiKey)
  {
    $this->apiKey = $apiKey;
  }

  public function setSiteId($siteId)
  {
    $this->siteId = $siteId;
  }

  /**
   * @return string ^[A-Z]{3}$ Валюта, символьный код согласно ISO 4217.
   */
  public function getCurrency()
  {
    return 'RUB';
  }

  public function getSuccessUrl()
  {
    return \Yii::app()->request->hostInfo.\Yii::app()->createUrl('qiwiPayment/success');
  }

  /**
   * Использовать холдирование или сразу списывать
   * @return string
   */
  public function isUseHold()
  {
    return $this->useHold;
  }
}