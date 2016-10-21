<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.exportOrders.ExportOrderManager');
/**
 * Class ExportOrderCommand
 */
class ExportOrderCommand extends LoggingCommand
{
  public function actionIndex()
  {
    $exportOrderManager = new ExportOrderManager();
    $exportOrderManager->prepareExport();
    $exportOrderManager->export();
    $exportOrderManager->finishExport();
  }
}