<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */

Yii::import('frontend.extensions.argillaImport.ImportManager');

chdir(GlobalConfig::instance()->rootPath);

// Игнорируем  E_NOTICE и E_NOTICE прежде всего для phpThumb, чтобы не прерывить импорт
error_reporting(E_ALL & ~E_NOTICE & ~E_NOTICE);

class ImagesImportCommand extends AbstractImagesImportCommand
{
  public function actionIndex()
  {
    try
    {
      $this->actionImportFromCsv();
      //$this->updateProducts();
    }
    catch(Exception $e)
    {
      $this->logger->error($e->getMessage());
    }
  }

  public function actionImportFromCsv()
  {
    $importManager = new ImportManager($this->logger);
    $importManager->createImport(ImportCreator::IMAGE_BY_CSV);
    $importManager->run();
  }

  private function updateProducts()
  {
    $sql = array(
      'UPDATE `{{product}}` SET visible=1 WHERE 1',
      'UPDATE `{{product}}` SET visible=0 WHERE id NOT IN (SELECT parent FROM `{{product_img}}` WHERE 1)',
    );

    foreach($sql as $query)
    {
      $command = new CDbCommand(Yii::app()->db, $query);
      $command->execute();
    }
  }
}