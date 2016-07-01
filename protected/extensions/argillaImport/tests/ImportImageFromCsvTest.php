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

Yii::import('frontend.extensions.argillaImport.importImageFromCsv.*');
Yii::import('frontend.extensions.argillaImport.importImageFromCsv.config.*');
Yii::import('frontend.extensions.argillaImport.importImageFromCsv.components.*');

class ImportImageFromCsvTest extends CDbTestCase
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

  /**
   * @var DummyConsoleFileLogger
   */
  protected $logger;

  public function setUp()
  {
    $currentDir = dirname(__FILE__);

    $fixtureManager = Yii::createComponent(array(
      'class' => 'SFixtureManager',
      'basePath' => $currentDir.'/fixtures/image'
    ));
    Yii::app()->setComponent('fixture', $fixtureManager, false);

    $this->productBehavior = new DaoProductBehavior();
    $this->productBehavior->init();

    $this->logger = new DummyConsoleFileLogger('test.log');

    $this->importConfig = new TestCsvImageImportConfig($this->logger);
    $this->importManager = new ImportManager($this->importConfig);

    parent::setUp();
  }

  public function testImportOffers()
  {
    $this->makeImport();

    $products = $this->productBehavior->getProductsByAttributes(array(), false, 'id');
  }

  protected function makeImport()
  {
    $this->importManager->run();

    if( !empty($this->logger->testLog['error']) )
    {
      print_r($this->logger->testLog['error']);
      $this->assertTrue(false);
    }
  }
}