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
/**
 * Class TemporaryTableImportTest
 */
class TemporaryTableImportTest extends CDbTestCase
{
  protected $fixtures = array(
    ':'.TemporaryDbManager::PRODUCT_TABLE,
    ':'.TemporaryDbManager::PRODUCT_PARAMETER_TABLE,
    ':'.TemporaryDbManager::PROPERTY_TABLE,
    ':'.TemporaryDbManager::VARIANT_TABLE,
  );

  /**
   * @var TemporaryDbManager $dbManager
   */
  protected $dbManager;

  /**
   * @var DaoProductBehavior $behavior
   */
  protected $productBehavior;

  /**
   * @var DaoParametersBehavior $parameterBehavior
   */
  protected $parameterBehavior;

  public function setUp()
  {
    $this->dbManager = new TemporaryDbManager();
    $this->dbManager->createTable();

    $currentDir = dirname(__FILE__);
    $this->getFixtureManager()->basePath = $currentDir.'/fixtures/temporary/';

    $this->productBehavior = new DaoProductBehavior();
    $this->productBehavior->init();

    $this->parameterBehavior = new DaoParametersBehavior();
    $this->parameterBehavior->init();

    parent::setUp();
  }

  public function testImport()
  {
    $logger = new DummyConsoleFileLogger('test.log');

    $import = new ImportManager($logger);
    $import->createImport(ImportCreator::FROM_TEMPORARY_TABLES);
    $import->run();

    $products = Arr::indexBy($this->productBehavior->getProductsWithoutModifications(new CDbCriteria()), 'sync_id');

    $product1 =  $products['00000000-0000-0000-0000-000000000001'];
    $this->assertEquals('00000000-0000-0000-0000-000000000001', $product1['sync_id']);

    $parameters = $this->parameterBehavior->getParametersByCondition('product_id = :product_id', array(':product_id' => $product1['id']), false, 'id');

    //$variants = $this->parameterBehavior->getVariantsByCondition()
  }

  public function tearDown()
  {
    $this->dbManager->clearTable();

    parent::tearDown();
  }
}