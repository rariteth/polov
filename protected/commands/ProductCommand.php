<?php
Yii::import('frontend.share.components.product.*');
Yii::import('frontend.share.components.*');

class ProductCommand extends LoggingCommand
{
  const EVENT_NEED_UPDATE_PRODUCTS = 'products.update';

  public function actionUpdateProducts()
  {
    $timerId = 'ProductDataUpdate';
    $this->logger->startTimer($timerId);

    $productUpdateManager = new ProductUpdateManager();
    $productSqlIterator = new ProductSqlIterator(new CDbCriteria());
    $productSqlIterator->attachEventHandler('onFetchData', function (CEvent $e) use ($productUpdateManager) {
      $productUpdateManager->updateByProductIdList($e->params['keys']);
    });

    $productSqlIterator->run();

    $this->logger->log('Обновление данных продуктов завершено '.$this->logger->finishTimer($timerId), true, true);

    Yii::app()->eventManager->trigger(argilla\elasticSearch\common\commands\ElasticSearchCommand::EVENT_NEED_INDEX_PRODUCTS_FACET);
  }
}