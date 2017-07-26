<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
/*Yii::import('frontend.share.behaviors.*');
Yii::import('backend.components.dumpStatus.*');
Yii::import('frontend.extensions.importFrom1C.*');
Yii::import('frontend.share.helpers.ImportHelper');
Yii::import('frontend.share.components.product.*');*/


Yii::import('frontend.extensions.argillaImport.ImportManager');
Yii::import('frontend.extensions.argillaImport.importPriceAndRemainder.ImportPriceAndRemainder');

/**
 * Class PriceAndRemainderImportCommand
 */
class PriceAndRemainderImportCommand extends AbstractImportCommand
{
  public $logFileName = 'price_and_remainder_import.log';

  public $loggingEnvironmentsByError = true;

  public function actionIndex()
  {
    $this->transaction->beginTransaction();
    try
    {
      $this->logger->startTimer(__CLASS__);

      $importManager = new ImportManager(new ImportPriceAndRemainder($this->logger));
      $importManager->run();

      //обновление available_for_order
      $this->updateAvailableForOrder(Yii::app()->dbMssql, Yii::app()->db);

      $this->reindex();

      $this->logger->log($this->logger->finishTimer(__CLASS__, 'Суммарное время выполнения: '), true);
    }
    catch(Exception $e)
    {
      $this->transaction->rollbackTransaction();
      throw $e;
    }
    $this->transaction->commitTransaction();
  }

  /**
   * Забираем список id из центральной базы со 2 склада
   * и проставляем продуктам available_for_order = true;
   *
   * @param CDbConnection $msSql
   * @param CDbConnection $db
   */
  protected function updateAvailableForOrder(CDbConnection $msSql, CDbConnection $db)
  {
    $list = $msSql->createCommand("SELECT t.id_assortment FROM dbo.t_remained_quantity (0,2) AS t")->queryColumn();
    $db->createCommand()->update('{{product}}', ['available_for_order' => 1], ['in', 'sync_id', $list]);
  }

  private function reindex()
  {
    $this->logger->log('Индексация фильтров', true);

    Yii::import('backend.modules.product.components.facet.FacetIndexer');
    $facetIndexer = new FacetIndexer(10000);
    $facetIndexer->reindexByAttributes(null, ['price', 'dump']);

    $path = Yii::getPathOfAlias('frontend.config.production').'.php';
    if( file_exists($path) )
      touch($path);
  }
}