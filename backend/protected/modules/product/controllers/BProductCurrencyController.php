<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2013 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product
 */
class BProductCurrencyController extends BController
{
  public $position = 80;

  public $name = 'Валюты';

  public $modelClass = 'BProductCurrency';

  public $enabled = true;

  /**
   * @param BProductCurrency $model
   */
  protected function actionSave($model)
  {
    $model->attachEventHandler('onAfterSave', function (CEvent $event) use($model) {
      Yii::app()->eventManager->makeAfterEnd(function (CEvent $e) use ($model, $event) {
        Yii::import('frontend.share.currency.CurrencyManager');
        Utils::longLife(30);
        Utils::finishRequest();
        $record = $event->sender;
        $currencyManager = new CurrencyManager();
        \argilla\core\db\Transaction::getInstance()->beginTransaction();
        try
        {
          $currencyManager->updatePriceForCurrencyList([$record]);
          \argilla\core\db\Transaction::getInstance()->commitTransaction();
        }
        catch(Throwable $throwable)
        {
          \argilla\core\db\Transaction::getInstance()->rollbackTransaction();
        }
      });
    });

    parent::actionSave($model);
  }
}