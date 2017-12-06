<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.DaoProduct');
Yii::import('frontend.extensions.eurowine.EurowineApi');
Yii::import('frontend.share.helper.Arr');

class UpdateBottleCountInBoxCommand extends LoggingCommand
{
  public function actionIndex()
  {
    Yii::app()->db->createCommand()->update('{{product}}', ['bottles_box' => 0], 'bottles_box != 0');

    //выбор поставщиков которые могут торговать ящиками
    $dealers = $this->command()
      ->select('id')
      ->from('dealers')
      ->where('site_visible = 1 AND box_sale = 1')
      ->queryColumn();

    //выбор id ассортимента реализуемого этими поставщиками
    $dealersAssortment = array_reduce($dealers, function ($assortment, $dealer) {
      $command = $this->command("SELECT id_assortment FROM dbo.get_assortmentDiallers_quantity(0, {$dealer})");
      //$command = $this->command("SELECT id_assortment FROM remainders WHERE id_dealer = {$dealer}");
      return array_merge($assortment, $command->queryColumn());
    }, []);

    //Оставляем только те id которые есть в базе сайта
    $dealersAssortment = Yii::app()->db->createCommand()
      ->select('sync_id')
      ->from('{{product}}')
      ->where(['in', 'sync_id', $dealersAssortment])
      ->queryColumn();

    //Выбираем товары из ЦБ
    $assortment = $this->command()
      ->from('assortment')
      ->where('bottles_box > 1')
      ->andWhere(['in', 'id', $dealersAssortment])
      ->queryAll();

    //Сгруппируем id товаров по количеству бутылок, чтобы делать Update по группам
    Yii::import('frontend.share.helpers.Arr');
    $updates = Arr::index($assortment, 'id', 'bottles_box');

    foreach ($updates as $count => $products) {
      Yii::app()->db->createCommand()->update('{{product}}', ['bottles_box' => $count], ['in', 'sync_id', array_keys($products)]);
    }
  }

  private function command($query = null)
  {
    return Yii::app()->dbMssql->createCommand($query);
  }
}