<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.productUpdate.*');
Yii::import('frontend.share.components.*');
class ProductDataUpdateCommand extends LoggingCommand
{
  public function actionIndex()
  {
    $timerId = 'ProductDataUpdate';
    $this->logger->startTimer($timerId);

    $productUpdateManager = new ProductUpdateManager();
    $productSqlIterator = new ProductSqlIterator(new CDbCriteria());
    $productSqlIterator->attachEventHandler('onFetchData', function (CEvent $e) use ($productUpdateManager) {
      $productUpdateManager->updateByProductIsList($e->sender['keys']);
    });

    $productSqlIterator->run();

    $this->logger->log($this->logger->finishTimer($timerId), true, true);
  }
}