<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.commands
 */

Yii::import('frontend.share.currency.CurrencyManager');

/**
 * Class UpdateCurrencyCommand
 *
 * Комана для обновления курса валюты товаров
 */
class UpdateCurrencyCommand extends CConsoleCommand
{
  public function actionIndex()
  {
    Yii::app()->db->beginTransaction();

    $currencyManager = new CurrencyManager();
    $currencyManager->calculateProductsCurrency();

    Yii::app()->db->currentTransaction->commit();
  }
}