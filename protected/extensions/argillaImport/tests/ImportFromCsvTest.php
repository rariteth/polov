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

class ImportFromCsvTest extends CDbTestCase
{
  protected $fixtures = array(
    ':'.DaoAssignmentBehavior::PRODUCT_SECTION_TABLE,
    ':'.DaoAssignmentBehavior::PRODUCT_TYPE_TABLE,
    ':'.DaoAssignmentBehavior::PRODUCT_CATEGORY_TABLE,
    ':'.DaoAssignmentBehavior::PRODUCT_ASSIGNMENT_TABLE,
    ':'.DaoParametersBehavior::PARAMETER_NAME_TABLE,
    ':'.DaoParametersBehavior::VARIANT_TABLE,
    ':'.DaoParametersBehavior::PARAMETER_TABLE,
    ':'.DaoParametersBehavior::PARAMETER_ASSIGNMENT_TABLE,
    ':'.DaoProductBehavior::PRODUCT_TABLE,
    ':'.DaoOfferBehavior::OFFER_TABLE,
    ':'.DaoOfferParametersBehavior::PARAMETER_TABLE,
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

  /**
   * @var DaoAssignmentBehavior $assignmentBehavior
   */
  protected $assignmentBehavior;

  /**
   * @var ImportManager
   */
  protected $importManager;

  protected $structureTables;
  protected $structureFields;
  protected $structureRelation;

  /**
   * @var DummyConsoleFileLogger
   */
  protected $logger;

  public function setUp()
  {
    $currentDir = dirname(__FILE__);

    $fixtureManager = Yii::createComponent(array(
      'class' => 'SFixtureManager',
      'basePath' => $currentDir.'/fixtures/temporary'
    ));
    Yii::app()->setComponent('fixture', $fixtureManager, false);

    $this->productBehavior = new DaoProductBehavior();
    $this->productBehavior->init();

    $this->parameterBehavior = new DaoParametersBehavior();
    $this->parameterBehavior->init();

    $this->assignmentBehavior = new DaoAssignmentBehavior();
    $this->assignmentBehavior->init();

    $this->logger = new DummyConsoleFileLogger('test.log');

    $importConfig = new TestCsvImportConfig($this->logger);

    $this->importManager = new ImportManager($importConfig);

    $aggregatorConfig = new TempTableAggregatorConfig();

    foreach(array_keys($aggregatorConfig->assignmentAttributes) as $value)
    {
      $this->structureTables[] = AssignmentHelper::tableNameToModel(AssignmentHelper::fieldToModel($value));
      $this->structureRelation[] = AssignmentHelper::fieldToRelation($value);
      $this->structureFields[] = $value;
    }

    parent::setUp();
  }

  public function testImportProducts()
  {
    $this->importManager->run();

    $products = $this->productBehavior->getProductsByAttributes(array(), false, 'id');

    $bikeCube = $products[1];
    $this->assertEquals('Велосипед Cube', $bikeCube['name']);
    $this->assertEquals('Хороший велосипед', $bikeCube['notice']);
    $this->assertEquals('cube_bike', $bikeCube['url']);
    $this->assertEquals('20000.00', $bikeCube['price']);
    $this->assertEquals('23000.00', $bikeCube['price_old']);
    $this->assertEquals('1', $bikeCube['visible']);
    $this->assertEquals('12345', $bikeCube['articul']);
    $this->assertEquals('111111111', $bikeCube['sync_id']);

    $bikeKross = $products[2];
    $this->assertEquals('Велосипед Kross', $bikeKross['name']);
    $this->assertEquals('', $bikeKross['notice']);
    $this->assertEquals('kross_bike', $bikeKross['url']);
    $this->assertEquals('18000.00', $bikeKross['price']);
    $this->assertEquals('0.00', $bikeKross['price_old']);
    $this->assertEquals('1', $bikeKross['visible']);
    $this->assertEquals('7777', $bikeKross['articul']);
    $this->assertEquals('222222222', $bikeKross['sync_id']);


    $bikesCatalog = $this->assignmentBehavior->getStructureElement($this->structureTables[0], array('name' => '00000000-1111-0001-0000-000000000000'));
    $this->assertEquals('Каталог Велосипедов', $bikesCatalog['name']);

    $bikes = $this->assignmentBehavior->getStructureElement($this->structureTables[1], array('sync_id' => '00000000-1111-0002-0000-000000000000'));
    $this->assertEquals('Велосипеды', $bikes['name']);

    $scooters = $this->assignmentBehavior->getStructureElement($this->structureTables[1], array('sync_id' => '00000000-1111-0006-0000-000000000000'));
    $this->assertEquals('Самокаты', $scooters['name']);
  }
}