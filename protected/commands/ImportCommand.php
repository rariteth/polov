<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.ImportManager');
Yii::import('frontend.extensions.importFrom1C.components.TemporaryDbManager');
Yii::import('frontend.extensions.argillaImport.tests.components.DummyConsoleFileLogger');

Yii::import('frontend.extensions.argillaImport.importFromCsv.*');
Yii::import('frontend.extensions.argillaImport.importFromCsv.config.*');
Yii::import('frontend.extensions.argillaImport.importFromCsv.components.*');
Yii::import('frontend.share.behaviors.dao.*');
Yii::import('frontend.extensions.argillaImport.tests.config.*');

Yii::import('frontend.share.helpers.DevTool');
class ImportCommand extends LoggingCommand
{
  public $loggingEnvironmentsByError = false;

  public function actionIndex()
  {
    /*    $import = new CatalogImport();
        $import->logger = $this->logger;
        $import->run();*/

    $import = new ImportManager(new CsvImportConfig($this->logger));
    $import->run();
  }
}