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
Yii::import('frontend.extensions.argillaImport.tests.config.*');

Yii::import('frontend.share.components.dao.*');
class ImportOffersFromCsvTest extends CDbTestCase
{
  protected $fixtures = array(
    ':'.DaoAssignment::PRODUCT_SECTION_TABLE,
    ':'.DaoAssignment::PRODUCT_TYPE_TABLE,
    ':'.DaoAssignment::PRODUCT_CATEGORY_TABLE,
    ':'.DaoAssignment::PRODUCT_ASSIGNMENT_TABLE,
    ':'.DaoAssignment::PRODUCT_TREE_ASSIGNMENT_TABLE,
    ':'.DaoParameters::PARAMETER_NAME_TABLE,
    ':'.DaoParameters::VARIANT_TABLE,
    ':'.DaoParameters::PARAMETER_TABLE,
    ':'.DaoParameters::PARAMETER_ASSIGNMENT_TABLE,
    ':'.DaoProduct::PRODUCT_TABLE,
    ':'.DaoOffer::OFFER_TABLE,
    ':'.DaoOfferParameters::PARAMETER_TABLE,
  );

  /**
   * @var TemporaryDbManager $dbManager
   */
  protected $dbManager;

  /**
   * @var DaoProduct $daoProduct
   */
  protected $daoProduct;

  /**
   * @var DaoParameters $daoParameter
   */
  protected $daoParameter;

  /**
   * @var DaoAssignment $daoAssignment
   */
  protected $daoAssignment;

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

    $this->daoProduct = new DaoProduct();
    $this->daoParameter = new DaoParameters();
    $this->daoAssignment = new DaoAssignment();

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