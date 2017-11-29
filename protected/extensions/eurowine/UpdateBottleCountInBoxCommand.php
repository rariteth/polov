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
    $this->updateBottleCount();
  }

  private function updateBottleCount()
  {
    $daoProduct = new DaoProduct();
    $criteria = new CDbCriteria();
    $criteria->condition = 'sync_id != ""';
    $productsWithSyncId = $daoProduct->getProductsByCriteria($criteria, false, 'id');

    $eurowineApi = new EurowineApi();
    $assortment = $eurowineApi->getAssortment(CHtml::listData($productsWithSyncId, 'sync_id', 'sync_id'));
    $this->updateChanged($assortment, $daoProduct);
  }

  /**
   * @param $assortment
   * @param DaoProduct $daoProduct
   *
   * @throws Exception
   */
  private function updateChanged($assortment, $daoProduct)
  {
    $groupByBottlesCount = Arr::indexBy($assortment, 'bottles_box', Arr::ALWAYS_ARRAY_INDEX_TYPE);

    foreach($groupByBottlesCount as $bottlesCount => $group)
    {
      $list = Arr::indexBy($group, 'id');
      $syncIdList = array_keys($list);

      $criteria = new CDbCriteria();
      $criteria->addInCondition('sync_id', $syncIdList);
      $daoProduct->updateProductByCriteria(['bottles_box' => intval($bottlesCount)], $criteria);
    }
  }
}