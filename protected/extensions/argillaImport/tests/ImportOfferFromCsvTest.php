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
    $this->importManager = new ImportManager($this->importConfig);

    parent::setUp();
  }

  public function testImportOffers()
  {
    $this->makeImport();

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

    $partition = Arr::indexBy($this->assignmentBehavior->getStructureElements($this->structureTables[0], array()), 'name');
    $this->assertTrue(isset($partition['Каталог']));

    $sections = Arr::indexBy($this->assignmentBehavior->getStructureElements($this->structureTables[1], array()), 'name');
    $this->assertTrue(isset($sections['Велосипеды']));
    $this->assertTrue(isset($sections['Самокаты']));

    $types = Arr::indexBy($this->assignmentBehavior->getStructureElements($this->structureTables[2], array()), 'name');
    $this->assertTrue(isset($types['Хардтейлы']));
    $this->assertTrue(isset($types['Двухподвесы']));

    $categories = Arr::indexBy($this->assignmentBehavior->getStructureElements($this->structureTables[3], array()), 'name');
    $this->assertTrue(isset($categories['Cube']));
    $this->assertTrue(isset($categories['Kross']));

    //$assignmentsTree = $this->assignmentBehavior->getAssignmentsTree(array());

    $assignments = Arr::indexBy($this->assignmentBehavior->getAssignmentsRaw(new CDbCriteria()), 'product_id');
    $assignmentBikeCube = $assignments[$bikeCube['id']];
    $this->assertEquals($assignmentBikeCube[$this->structureFields[0]], $partition['Каталог']['id']);
    $this->assertEquals($assignmentBikeCube[$this->structureFields[1]], $sections['Велосипеды']['id']);
    $this->assertEquals($assignmentBikeCube[$this->structureFields[2]], $types['Хардтейлы']['id']);
    $this->assertEquals($assignmentBikeCube[$this->structureFields[3]], $categories['Cube']['id']);

    $assignmentBikeKross = $assignments[$bikeKross['id']];
    $this->assertEquals($assignmentBikeKross[$this->structureFields[1]], $sections['Велосипеды']['id']);
    $this->assertEquals($assignmentBikeKross[$this->structureFields[2]], $types['Двухподвесы']['id']);
    $this->assertEquals($assignmentBikeKross[$this->structureFields[3]], $categories['Kross']['id']);

    $criteria = new CDbCriteria();
    $criteria->compare('parent', '<>1');
    $paramsName = $this->parameterBehavior->getParametersNameByCriteria($criteria, false, 'name');

    $this->assertEquals('text', $paramsName['Вес']['type']);
    $this->assertEquals('checkbox', $paramsName['Размер']['type']);

    $variants = $this->parameterBehavior->getVariantsByAttributes(array(), false, 'param_id');
    $this->assertFalse(isset($variants[$paramsName['Вес']['id']]));

    $parameters = $this->parameterBehavior->getParametersByAttributes(array(), false, 'product_id');
    $parametersBikeCube = Arr::indexBy($parameters[$bikeCube['id']], 'param_id');

    $variantsSize = Arr::indexBy($variants[$paramsName['Размер']['id']], 'name');
    $this->assertEquals($parametersBikeCube[$paramsName['Размер']['id']]['variant_id'], $variantsSize['19']['id']);

    $this->assertEquals($parametersBikeCube[$paramsName['Вес']['id']]['value'], '10');
    $this->assertNull($parametersBikeCube[$paramsName['Вес']['id']]['variant_id']);

    $paramsGroup = $this->parameterBehavior->getParameterGroupsByAttributes(array(''), false, 'name');
    $this->assertTrue(isset($paramsGroup['Общие']));
    $this->assertTrue(isset($paramsGroup['Велосипеды']));
    $this->assertTrue(isset($paramsGroup['Самокаты']));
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