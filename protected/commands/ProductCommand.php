<?php
Yii::import('frontend.share.components.product.*');
Yii::import('frontend.share.components.*');

class ProductCommand extends  LoggingCommand
{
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

    $this->logger->log($this->logger->finishTimer($timerId), true, true);
  }
}