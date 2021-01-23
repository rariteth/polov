<?php
/**
 * Class BProductCurrencyBehavior
 *
 * Поведение для рассчета цены ТП, заданной в валюте
 *
 * Examples:
 * <pre>
 *
 * public function behaviors()
 * {
 *   return array(
 *     'currencyBehavior' => array('class' => 'BProductCurrencyBehavior'),
 *   );
 * }
 *
 *
 * @property BProduct $owner
 * @property string $price_raw
 *
 */
class BProductCurrencyBehavior extends SActiveRecordBehavior
{
  protected $oldCurrencyId;

  /**
   * @throws CHttpException
   */
  public function init()
  {
    if( !($this->owner instanceof BProduct))
      throw new CHttpException(500, 'Поведение BProductCurrencyBehavior работает только с продуктами!');

    if( !array_key_exists('currency_id', $this->owner->attributes) )
      throw new CHttpException(500, 'В модели отсутствует обязательный атрибут "currency_id"!');

    $this->attachValidators();
  }

  public function afterSave($event)
  {
    /** @var BProduct $newRecord */
    $newRecord = $event->sender;

    if( $newRecord->currency_id != $this->oldCurrencyId)
      $this->updateOffersCurrency();
  }

  public function afterFind($event)
  {
    $this->oldCurrencyId = $this->owner->currency_id;
  }

  private function updateOffersCurrency()
  {
    /** @var BOffer $offer */
    foreach($this->owner->offers as $offer)
    {
      $offer->save(false);
    }
  }

  private function attachValidators()
  {
    $this->owner->getValidatorList()->add(
      CValidator::createValidator('CNumberValidator', $this->owner, 'currency_id')
    );
  }
}