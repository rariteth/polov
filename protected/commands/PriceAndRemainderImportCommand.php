<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.*');
Yii::import('frontend.share.behaviors.*');
Yii::import('backend.components.dumpStatus.*');
Yii::import('frontend.share.components.productUpdate.*');
/**
 * Class PriceAndRemainderImportCommand
 * @mixin CurrentTransactionBehavior
 */
class PriceAndRemainderImportCommand extends LoggingCommand
{
  public $loggingEnvironmentsByError = true;

  public function behaviors()
  {
    return array(
      'currentTransactionBehavior' => array('class' => 'frontend.share.behaviors.CurrentTransactionBehavior')
    );
  }

  public function actionIndex()
  {
    $this->beginTransaction();
    try
    {
      $this->updatePriceAndRemainder();
      $this->updateDumpStatus();
      $this->updateProducts();
    }
    catch(Exception $e)
    {
      $this->rollbackTransaction();
      throw $e;
    }
    $this->commitTransaction();
  }

  protected function updatePriceAndRemainder()
  {
    $import = new PriceAndRemainderImport();
    $import->logger = $this->logger;
    $import->run();
  }

  protected function updateDumpStatus()
  {
    $this->logger->log('Обновление статуса остатков');

    $dumpStatusManager = new DumpStatusManager();
    $dumpStatusManager->update();
  }

  protected function updateProducts()
  {
    $this->logger->log('Обновление цен продуктов');

    $productUpdateManager = new ProductUpdateManager();
    $productSqlIterator = new ProductSqlIterator(new CDbCriteria());
    $productSqlIterator->attachEventHandler('onFetchData', function (CEvent $e) use ($productUpdateManager) {
      $productUpdateManager->updateByProductIsList($e->params['keys']);
    });

    $productSqlIterator->run();
  }
}