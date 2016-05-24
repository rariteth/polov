<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.CatalogImport');

Yii::import('frontend.share.helpers.DevTool');
class ImportCommand extends LoggingCommand
{
  public $loggingEnvironmentsByError = false;

  public function actionIndex()
  {
    $import = new CatalogImport();
    $import->logger = $this->logger;
    $import->run();
  }
}