<?php
/**
 * Class BOfferCurrencyBehavior
 *
 * Поведение для рассчета цены ТП, заданной в валюте
 *
 * Examples:
 * <pre>
 * public function behaviors()
 * {
 *   return [
 *     'currencyBehavior' => ['class' => 'BOfferCurrencyBehavior'],
 *   ];
 * }
 *
 *
 * @property BOffer $owner
 * @property string $price_raw
 *
 */
class BOfferCurrencyBehavior extends SActiveRecordBehavior
{
  /**
   * @throws CHttpException
   */
  public function init()
  {
    if( !($this->owner instanceof BOffer))
      throw new CHttpException(500, 'Поведение BOfferCurrencyBehavior работает только с ПТ!');

    if( !array_key_exists('price_raw', $this->owner->attributes) )
      throw new CHttpException(500, 'В модели отсутствует обязательный атрибут "price_raw"!');

    $this->attachValidators();
  }

  public function beforeSave($event)
  {
    $this->setCurrencyPrice();
  }

  public function getCurrencyName(): string
  {
    return Arr::get(BProductCurrency::listData(), $this->getCurrencyId());
  }

  protected function getCurrencyId()
  {
    return $this->owner->product->currency_id;
  }

  public function setCurrencyPrice()
  {
    /**
     * @var BProductCurrency $currency
     */
    if( !empty($this->owner->price_raw) )
    {
      $currency = BProductCurrency::model()->findByPk($this->getCurrencyId());
      $this->owner->setPrice($this->owner->price_raw * $currency->getRate());
    }
  }

  protected function attachValidators()
  {
    $this->owner->getValidatorList()->add(
      CValidator::createValidator('CNumberValidator', $this->owner, 'price_raw')
    );
  }
}