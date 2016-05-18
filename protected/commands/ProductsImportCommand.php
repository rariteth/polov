<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */

Yii::import('frontend.extensions.argillaImport.ImportManager');

chdir(GlobalConfig::instance()->rootPath);

class ProductsImportCommand extends AbstractImportCommand
{
  public function actionIndex()
  {
    try
    {
      $importManager = new ImportManager($this->logger);
      $importManager->createImport(ImportCreator::FROM_CSV);
      $importManager->run();
      $this->reindex();
    }
    catch(Exception $e)
    {
      $this->logger->error($e->getMessage());
    }
  }

  private function reindex()
  {
    $runner = new CConsoleCommandRunner();
    $runner->commands = array(
      'indexer' => array(
        'class' => 'frontend.commands.IndexerCommand',
      ),
    );

    ob_start();
    $runner->run(array('yiic', 'indexer', 'refresh'));
    return ob_get_clean();
  }
}