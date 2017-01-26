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

Yii::import('frontend.extensions.argillaImport.importFromTempTable.*');
Yii::import('frontend.extensions.argillaImport.importFromTempTable.config.*');
Yii::import('frontend.extensions.argillaImport.importFromTempTable.components.*');
Yii::import('frontend.share.components.dao.*');

/**
 * Class ImportFromTempTableTest
 */
class ImportFromTempTableUpdateOfferParams extends CDbTestCase
{
  protected $fixtures = array(
    ':'.TemporaryDbManager::PRODUCT_TABLE,
    ':'.TemporaryDbManager::PRODUCT_PARAMETER_TABLE,
    ':'.TemporaryDbManager::PROPERTY_TABLE,
    ':'.TemporaryDbManager::VARIANT_TABLE,
    ':'.TemporaryDbManager::OFFER_PRICE_TABLE,
    ':'.TemporaryDbManager::PRODUCT_ASSIGNMENT_TABLE,
    ':'.TemporaryDbManager::GROUP_TABLE,
    ':'.TemporaryDbManager::PRODUCT_OFFER_TABLE,
    ':'.TemporaryDbManager::OFFER_PARAMETER_TABLE,
    ':'.DaoAssignment::PRODUCT_ASSIGNMENT_TABLE,
    ':'.DaoParameter::PARAMETER_NAME_TABLE,
    ':'.DaoParameter::VARIANT_TABLE,
    ':'.DaoParameter::PARAMETER_TABLE,
    ':'.DaoParameter::PARAMETER_ASSIGNMENT_TABLE,
    ':'.DaoProduct::PRODUCT_TABLE,
    ':'.DaoOffer::OFFER_TABLE,
    ':'.DaoOfferParameter::PARAMETER_TABLE,
    ':{{product}}',
    ':{{product_assignment}}',
    ':{{product_tree_assignment}}',
    ':{{product_param_name}}',
    ':{{product_param}}',
    ':{{product_section}}',
    ':{{product_type}}',
    ':{{product_offer}}',
    ':{{product_offer_param}}',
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
   * @var DaoParameter $daoParameter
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
      'basePath' => $currentDir.'/fixtures/temporary/updateOfferParams'
    ));
    Yii::app()->setComponent('fixture', $fixtureManager, false);

    $this->dbManager = new TemporaryDbManager();
    $this->dbManager->clearTable();
    $this->dbManager->createTable();

    $this->daoProduct = new DaoProduct();
    $this->daoParameter = new DaoParameter();
    $this->daoAssignment = new DaoAssignment();

    $this->logger = new DummyConsoleFileLogger('test.log');

    $importConfig = new TempTableImportConfig($this->logger);
    $mock = $this->getMock('ImportFromTempTable', ['createConfig'], [$this->logger]);
    $mock->expects($this->once())->method('createConfig')->will(
      $this->returnValue($importConfig)
    );

    $importConfig->init();
    $this->importManager = new ImportManager($mock);

    foreach(array_keys($importConfig->getAggregatorConfig()->getAttributes(TempTableAggregatorConfig::ASSIGNMENT_CONF_SECTION)->getConfigAttributes()) as $value)
    {
      $this->structureTables[] = AssignmentHelper::fieldToTableName($value);
      $this->structureRelation[] = AssignmentHelper::fieldToType($value);
      $this->structureFields[] = $value;
    }

    parent::setUp();
  }

  public function testUpdateOfferParams()
  {
    $offer = new DaoOffer();

    $offers = $offer->getOffersByAttributes(array(), false, 'sync_id');
    $offerSmall = $offers['00000000-0000-0000-0000-000000001000#00000000-0000-0000-0000-50000001000'];
    $this->assertEquals('Елка молодая', $offerSmall['name']);
    $this->assertEquals('4000.00', $offerSmall['price']);
    $this->assertEquals('6000.00', $offerSmall['price_old']);
    $this->assertEquals('7000', $offerSmall['articul']);

    //$paramsGroup = $this->daoParameter->getParameterGroupsByAttributes(array(''), false, 'name');
    $criteria = new CDbCriteria();
    $criteria->compare('parent', '<>1');
    $paramsName = $this->daoParameter->getParametersNameByCriteria($criteria, false, 'sync_id');
    $paramHeight = $paramsName['00000000-0000-0000-0001-00000000008'];
    $this->assertEquals('Высота', $paramHeight['name']);
    $this->assertEquals('text', $paramHeight['type']);

    $paramTypeHandlebar = $paramsName['00000000-0000-0000-0001-00000000009'];
    $this->assertEquals('Тип руля', $paramTypeHandlebar['name']);
    $this->assertEquals('checkbox', $paramTypeHandlebar['type']);

    $offerParam = new DaoOfferParameter();
    $params = $offerParam->getParametersByAttributes(['offer_id' => $offerSmall['id']], false, 'param_id');

    $this->assertEquals('1000', $params[$paramHeight['id']]['value']);
    $this->assertEquals(null, $params[$paramHeight['id']]['variant_id']);

    $var1 = $params[$paramTypeHandlebar['id']][0];
    $this->assertEquals(null, $var1['value']);
    $this->assertEquals(2, $var1['variant_id']);

    $var2 = $params[$paramTypeHandlebar['id']][1];
    $this->assertEquals(null, $var2['value']);
    $this->assertEquals(3, $var2['variant_id']);

    $this->makeImport();

    $this->assertTrue(empty($this->logger->testLog['warning']));
    $this->assertTrue(empty($this->logger->testLog['error']));

    //after update
    $offers = $offer->getOffersByAttributes(array(), false, 'sync_id');
    $offerSmall = $offers['00000000-0000-0000-0000-000000001000#00000000-0000-0000-0000-50000001000'];
    $this->assertEquals('Елка потрепанная', $offerSmall['name']);
    $this->assertEquals('4000.00', $offerSmall['price']);
    $this->assertEquals('6000.00', $offerSmall['price_old']);
    $this->assertEquals('7005', $offerSmall['articul']);

    $criteria = new CDbCriteria();
    $criteria->compare('parent', '<>1');
    $paramsName = $this->daoParameter->getParametersNameByCriteria($criteria, false, 'sync_id');
    $paramHeight = $paramsName['00000000-0000-0000-0001-00000000008'];
    $this->assertEquals('Высота', $paramHeight['name']);
    $this->assertEquals('text', $paramHeight['type']);

    $paramTypeHandlebar = $paramsName['00000000-0000-0000-0001-00000000009'];
    $this->assertEquals('Тип руля', $paramTypeHandlebar['name']);
    $this->assertEquals('checkbox', $paramTypeHandlebar['type']);

    $offerParam = new DaoOfferParameter();
    $params = $offerParam->getParametersByAttributes(['offer_id' => $offerSmall['id']], false, 'param_id');

    $this->assertEquals('2000', $params[$paramHeight['id']]['value']);
    $this->assertEquals(null, $params[$paramHeight['id']]['variant_id']);

    $this->assertEquals(null, $params[$paramTypeHandlebar['id']]['value']);
    $this->assertEquals(5, $params[$paramTypeHandlebar['id']]['variant_id']);
  }

  public function tearDown()
  {
    parent::tearDown();
  }

  protected function makeImport()
  {
    $this->importManager->run();

    if( !empty($this->logger->testLog['error']) )
      print_r($this->logger->testLog['error']);
  }
}