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


class ImportOffersFromCsvTest extends CDbTestCase
{
  protected $fixtures = array(
    ':'.DaoAssignmentBehavior::PRODUCT_SECTION_TABLE,
    ':'.DaoAssignmentBehavior::PRODUCT_TYPE_TABLE,
    ':'.DaoAssignmentBehavior::PRODUCT_CATEGORY_TABLE,
    ':'.DaoAssignmentBehavior::PRODUCT_ASSIGNMENT_TABLE,
    ':'.DaoAssignmentBehavior::PRODUCT_TREE_ASSIGNMENT_TABLE,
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

  /**
   * @var TestCsvImportConfig
   */
  protected $importConfig;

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

    $this->importConfig = new TestCsvOfferImportConfig($this->logger);
    $mock = $this->getMock('ImportOffersFromCsv', ['createConfig'], [$this->logger]);
    $mock->expects($this->once())->method('createConfig')->will(
      $this->returnValue($this->importConfig)
    );

    $this->importManager = new ImportManager($mock);

    parent::setUp();
  }

  public function testImportOffers()
  {
    $this->makeImport();
  }

  protected function makeImport()
  {
    $this->importManager->run();

    $this->structureTables = array();
    $this->structureRelation = array();
    $this->structureFields = array();

    foreach(array_keys($this->importConfig->getAggregatorConfig()->getAttributes(TempTableAggregatorConfig::ASSIGNMENT_CONF_SECTION)->getConfigAttributes()) as $value)
    {
      $this->structureTables[] = AssignmentHelper::tableNameToModel(AssignmentHelper::fieldToModel($value));
      $this->structureRelation[] = AssignmentHelper::fieldToRelation($value);
      $this->structureFields[] = $value;
    }

    if( !empty($this->logger->testLog['error']) )
    {
      print_r($this->logger->testLog['error']);
      $this->assertTrue(false);
    }
  }
}