<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.CatalogImport');
class ImportCommand extends LoggingCommand
{
  public function actionIndex()
  {
    $import = new CatalogImport();
    $import->logger = $this->logger;
    $import->run();

    /*    $gc = GlobalConfig::instance();
      $gc->loader->addNamespace('Zenwalker\CommerceML', $gc->frontendPath.'/extensions/Zenwalker/CommerceML/');

      $commerce = new Zenwalker\CommerceML\CommerceML;

      $files = CFileHelper::findFiles($gc->rootPath.'/f/1c');

      foreach($files as $file)
      {
        $commerce->addXmls($file);
      }

      $r = $commerce->getProducts();*/
    //memory_get_usage()
  }
}