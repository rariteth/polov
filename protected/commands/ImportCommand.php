<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.ImportManager');
Yii::import('frontend.extensions.importFrom1C.components.TemporaryDbManager');
Yii::import('frontend.extensions.argillaImport.tests.components.DummyConsoleLogger');

Yii::import('frontend.extensions.argillaImport.importFromCsv.*');
Yii::import('frontend.extensions.argillaImport.importFromCsv.config.*');
Yii::import('frontend.extensions.argillaImport.importFromCsv.components.*');
Yii::import('frontend.extensions.argillaImport.tests.config.*');

Yii::import('frontend.extensions.argillaImport.importOfferFromCsv.*');
Yii::import('frontend.extensions.argillaImport.importOfferFromCsv.config.*');
Yii::import('frontend.extensions.argillaImport.importOfferFromCsv.components.*');

Yii::import('frontend.extensions.argillaImport.importImageFromCsv.*');
Yii::import('frontend.extensions.argillaImport.importImageFromCsv.config.*');
Yii::import('frontend.extensions.argillaImport.importImageFromCsv.components.*');
Yii::import('frontend.extensions.argillaImport.components.writer.*');

Yii::import('frontend.share.helpers.DevTool');
Yii::import('frontend.share.components.dao.*');

class ImportCommand extends AbstractImportCommand
{
  public $loggingEnvironmentsByError = false;

  /**
   * @param $t
   *
   * @throws CDbException
   * @throws WarningException
   */
  public function actionIndex($t)
  {
    switch(mb_strtolower($t))
    {
      case 'productscsv':
        $this->importProductsFromCsv();
        break;

      case 'offerscsv':
        $this->importOffersFromCsv();
        break;

      case 'images':
        $this->importImages();
        break;

      /*      case 'news':
              $this->importNews();
              break;*/

      case 'catalog':
        $this->importFrom1C();
        //$this->importFromTempTables();
        break;

      case 'params':
        $this->importParameters();
        break;


      case 'collections':
        $this->importCollections();
        break;

      case 'collectionimages':
        $this->importCollectionImages();
        break;

      case 'simple':
        $this->simpleImport();
        break;

      case 'association':
        $this->importAssociation();
        break;

      case 'orders':
        $this->importOrders();
        break;

      case 'tags':
        $this->importTags();
        break;

      case 'commonassociation':
        $this->importCommonAssociation();
        break;

      default:
        echo 'Не правильный тип импорта '.$t.PHP_EOL;
        echo 'Допустимые значения: simple, association, productscsv, catalog, offerscsv, images, collectionimages, orders, tags, commonassociation, params, collections'.PHP_EOL;
    }
  }

  /**
   * @throws Exception
   */
  protected function importFrom1C()
  {
    if( $this->confirm('Вы желаете предварительно очистить базу?', false) )
    {
      $clearTable = new \argilla\core\db\ClearTable($this->logger);
      $clearTable->setTablesList([
        '{{product}}',
        '{{product_assignment}}',
        '{{product_param}}',
        '{{product_param_variant}}',
        '{{product_param_assignment}}',
        '{{product_tree_assignment}}',
        '{{product_region}}',
        '{{product_district}}',
        '{{product_type}}',
        '{{product_country}}',
        '{{product_category}}',
        '{{product_collection}}',
        '{{product_partition}}',
        '{{product_section}}',
        //'{{product_param_name}}',
        //'{{product_offer_param}}',
        //'{{product_offer}}',
        '{{association}}',
        '{{product_common_association}}',
        //'{{product_img}}',
        //'{{product_size_dictionary}}',
        '{{product_unit}}',
      ]);
      $clearTable->clear();
    }

    $catalogExchange = new \argilla\import\product\ProductImport();
    $catalogExchange->run();
    /*    Yii::import('frontend.extensions.importFrom1C.CatalogImport');

        try
        {
          $this->transaction->beginTransaction();
          $import = new CatalogImport();
          $import->logger = $this->logger;
          $import->run();
          $this->transaction->commitTransaction();
        }
        catch(Exception $e)
        {
          $this->transaction->rollbackTransaction();
          $this->logger->error('Откат транзакции');
        }*/
  }

  protected function importParameters()
  {
    $parameterExchange = new \argilla\import\parameter\ParameterImport();
    $parameterExchange->run();
  }

  /**
   * @throws Exception
   */
  protected function importCollections()
  {
    $import = new \argilla\import\collection\CollectionImport();
    $import->run();

    $command = new oboima\command\CollectionCommand();
    $command->updateProductDump();
    $command->updateProductHidePrice();
    $command->refreshAssignmentVisible();
  }

  /**
   * @throws Exception
   */
  protected function importCollectionImages()
  {
    $import = new \argilla\import\collectionImage\ImageImport();
    $import->run();
  }

  /*  protected function importFromTempTables()
    {
      $import = new ImportManager(new ImportFromTempTable($this->logger));
      $import->run();
    }*/

  protected function importProductsFromCsv()
  {
    if( $this->confirm('Вы желаете предварительно очистить базу?', false) )
    {
      Yii::app()->db->schema->commandBuilder->createSqlCommand('SET foreign_key_checks = 0')->execute();

      $clearTable = new \argilla\core\db\ClearTable($this->logger);
      $clearTable->setTablesList([
        '{{product}}',
        '{{product_assignment}}',
        '{{product_param}}',
        '{{product_param_variant}}',
        '{{product_tree_assignment}}',
        '{{product_partition}}',
        '{{product_type}}',
        '{{product_country}}',
        '{{product_category}}',
        '{{product_collection}}',
        '{{product_section}}',
        '{{product_param_name}}',
        '{{product_offer_param}}',
        '{{product_offer}}',
        //'{{association}}',
        '{{product_common_association}}',
        '{{product_img}}',
      ]);
      $clearTable->clear();

      $dao = new DaoAssociation();
      $dao->deleteAssociationByAttributes(['dst' => 'BProduct']);
      $dao->deleteAssociationByAttributes(['src' => 'BProduct']);

      Yii::app()->db->schema->commandBuilder->createSqlCommand('SET foreign_key_checks = 1')->execute();
    }

    $import = new ImportManager(new ImportFromCsv($this->logger));
    $import->run();
  }

  protected function importCommonAssociation()
  {
    Yii::import('frontend.extensions.argillaImport.importCommonAssociation.*');
    Yii::import('frontend.extensions.argillaImport.importCommonAssociation.config.*');
    Yii::import('frontend.extensions.argillaImport.importCommonAssociation.components.*');
    Yii::import('frontend.extensions.argillaImport.components.writer.*');

    $import = new ImportManager(new ImportCommonAssociation($this->logger));
    $import->run();
  }

  /**
   * @throws CDbException
   * @throws WarningException
   */
  protected function importOffersFromCsv()
  {
    if( $this->confirm('Вы желаете предварительно очистить таблицы product_offer_param и product_offer?', false) )
    {
      $clearTable = new \argilla\core\db\ClearTable($this->logger);
      $clearTable->setTablesList([
        '{{product_offer_param}}',
        '{{product_offer}}',
      ]);
      $clearTable->clear();
    }

    $import = new ImportManager(new  ImportOffersFromCsv($this->logger));
    $import->run();
  }

  /**
   * @throws CDbException
   * @throws WarningException
   */
  protected function importImages()
  {
    $clearTable = new \argilla\core\db\ClearTable($this->logger);
    $clearTable->setTablesList([
      '{{product_img}}',
    ]);
    $clearTable->clear();

    $import = new ImportManager(new ImportImageFromCsv($this->logger));
    $import->run();

/*    $import = new \argilla\import\image\ImageImport();
    $import->run();*/
  }

  protected function importNews()
  {
    Yii::import('frontend.extensions.argillaImport.importNewsFromCsv.*');
    Yii::import('frontend.extensions.argillaImport.importNewsFromCsv.config.*');
    Yii::import('frontend.extensions.argillaImport.importNewsFromCsv.components.*');
    Yii::import('frontend.extensions.argillaImport.components.writer.*');

    $import = new ImportManager(new ImportNewsFromCsv($this->logger));
    $import->run();
  }

  protected function importAssociation()
  {
    Yii::import('frontend.extensions.argillaImport.importAssociation.*');
    Yii::import('frontend.extensions.argillaImport.importAssociation.config.*');
    Yii::import('frontend.extensions.argillaImport.importAssociation.components.*');
    Yii::import('frontend.extensions.argillaImport.components.writer.*');

    $import = new ImportManager(new ImportAssociation($this->logger));
    $import->run();
  }

  protected function importOrders()
  {
    Yii::import('frontend.extensions.importFrom1C.OrderImport');
    Yii::import('frontend.share.components.LogService');
    $import = new OrderImport();
    $import->logger = new LogService('import_orders_log.log');
    $import->run();
  }

  protected function simpleImport()
  {
    Yii::import('frontend.extensions.argillaImport.importSimple.ImportSimple');

    $import = new ImportManager(new ImportSimple($this->logger));
    $import->run();
  }

  protected function importTags()
  {
    Yii::import('frontend.extensions.argillaImport.importTags.*');
    Yii::import('frontend.extensions.argillaImport.importTags.config.*');
    Yii::import('frontend.extensions.argillaImport.importTags.components.*');
    Yii::import('frontend.extensions.argillaImport.components.writer.*');

    $import = new ImportManager(new ImportTags($this->logger));
    $import->run();
  }
}