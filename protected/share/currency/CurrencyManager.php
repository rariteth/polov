<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.currency.CRBCurrency');

class CurrencyManager
{
  const USD = 'USD';

  const EUR = 'EUR';

  public $allowedCurrencyKeys = array(
    self::USD => 'Доллар США',
    self::EUR => 'Евро'
  );

  public function getCurrency($currencyKey, $round = 2)
  {
    if( empty($currencyKey) )
      return null;

    if( !isset($this->allowedCurrencyKeys[$currencyKey]) )
      throw new CHttpException(500, 'Неизвестный ключ валюты '.CHtml::encode($currencyKey));

    $currency = $this->getLocalRate($currencyKey);

    if( is_null($currency) )
      $currency = $this->getCRBRate($currencyKey);

    return $currency ? round($currency, $round) : null;
  }

  public function getLocalRate($currencyKey)
  {
    $localRatePrefix = array(
      self::USD => 'bux',
      self::EUR => 'euro'
    );

    $path = '/tmp/'.$localRatePrefix[$currencyKey].'4.txt';

    if( file_exists($path) )
    {
      $rate = file_get_contents($path);

      return $rate / 10000;
    }

    return null;
  }

  public function getCRBRate($currencyKey)
  {
    return CRBCurrency::getCurrency($currencyKey);
  }

  public function calculateProductsCurrency()
  {
    Utils::longLife(30);

    Yii::import('backend.components.*');
    Yii::import('backend.components.db.*');
    Yii::import('backend.components.interfaces.*');
    Yii::import('backend.modules.product.models.*');
    Yii::import('frontend.share.*');
    Yii::import('frontend.share.helpers.*');
    Yii::import('frontend.share.formatters.*');
    Yii::import('frontend.share.validators.*');
    Yii::import('ext.upload.components.*');

    /** @var BProductCurrency[] $currencyList */
    $currencyList = BProductCurrency::model()->findAll();
    foreach($currencyList as $currency)
    {
      $currency->updateAutoRate();
    }

    $this->updatePriceForCurrencyList($currencyList);
  }

  public function updatePriceForCurrencyList(array $currencyList)
  {
    foreach($currencyList as $currency)
    {
      $this->updateCurrencyOffersWithDiscount($currency);
      $this->updateCurrencyOffersWithoutDiscount($currency);
    }

    Yii::app()->eventManager->trigger(ProductCommand::EVENT_NEED_UPDATE_PRODUCTS);
    /* $builder = Yii::app()->db->getCommandBuilder();
    $command = $builder->createSqlCommand("UPDATE {{product}} SET `price` = :rate * `price_raw` WHERE `currency_id` = :id;");
    $command->execute([
        ':rate' => $currency->getRate(),
        ':id' => $currency->id
      ]
    );*/
  }

  protected function updateCurrencyOffersWithoutDiscount(BProductCurrency $currency)
  {
    $builder = Yii::app()->db->getCommandBuilder();
    $command = $builder->createSqlCommand("UPDATE {{product_offer}} AS o 
        JOIN {{product}} AS p ON p.id = o.product_id
        SET o.price = :rate * o.price_raw        
        WHERE p.currency_id = :id AND o.discount_id = 0;");
    $command->execute([
        ':rate' => $currency->getRate(),
        ':id' => $currency->id
    ]);
  }

  protected function updateCurrencyOffersWithDiscount(BProductCurrency $currency)
  {
    $discountService = new \argilla\modules\discount\components\DiscountService();
    $discountService->refreshDiscountByCurrency($currency->id, $currency->getRate());
  }
}