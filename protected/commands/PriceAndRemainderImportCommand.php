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
    $this->updatePriceAndRemainder();
    $this->updateDumpStatus();
  }

  protected function updatePriceAndRemainder()
  {
    $import = new PriceAndRemainderImport();
    $import->logger = $this->logger;
    $this->beginTransaction();

    try
    {
      $import->run();
    }
    catch(Exception $e)
    {
      $this->rollbackTransaction();
      throw $e;
    }
    $this->commitTransaction();
  }

  protected function updateDumpStatus()
  {
    $dumpStatusManager = new DumpStatusManager();
    $dumpStatusManager->update();
  }
}