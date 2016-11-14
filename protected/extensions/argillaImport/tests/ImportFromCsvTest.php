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
class ImportFromCsvTest extends CDbTestCase
{
  protected $fixtures = array(
    ':'.DaoAssignment::PRODUCT_SECTION_TABLE,
    ':'.DaoAssignment::PRODUCT_TYPE_TABLE,
    ':'.DaoAssignment::PRODUCT_CATEGORY_TABLE,
    ':'.DaoAssignment::PRODUCT_ASSIGNMENT_TABLE,
    ':'.DaoAssignment::PRODUCT_TREE_ASSIGNMENT_TABLE,
    ':'.DaoParameter::PARAMETER_NAME_TABLE,
    ':'.DaoParameter::VARIANT_TABLE,
    ':'.DaoParameter::PARAMETER_TABLE,
    ':'.DaoParameter::PARAMETER_ASSIGNMENT_TABLE,
    ':'.DaoProduct::PRODUCT_TABLE,
    ':'.DaoOffer::OFFER_TABLE,
    ':'.DaoOfferParameter::PARAMETER_TABLE,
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
    $this->daoParameter = new DaoParameter();
    $this->daoAssignment = new DaoAssignment();

    $this->logger = new DummyConsoleFileLogger('test.log');

    $this->importConfig = new TestCsvImportConfig($this->logger);

    $mock = $this->getMock('ImportFromCsv', ['createConfig'], [$this->logger]);
    $mock->expects($this->once())->method('createConfig')->will(
      $this->returnValue($this->importConfig)
    );

    $this->importManager = new ImportManager($mock);

    parent::setUp();
  }

  public function testImportProducts()
  {
    $this->makeImport();

    $products = $this->daoProduct->getProductsByAttributes(array(), false, 'id');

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

    $partition = Arr::indexBy($this->daoAssignment->getStructureElements($this->structureTables[0], array()), 'name');
    $this->assertTrue(isset($partition['Каталог']));

    $sections = Arr::indexBy($this->daoAssignment->getStructureElements($this->structureTables[1], array()), 'name');
    $this->assertTrue(isset($sections['Велосипеды']));
    $this->assertTrue(isset($sections['Самокаты']));

    $types = Arr::indexBy($this->daoAssignment->getStructureElements($this->structureTables[2], array()), 'name');
    $this->assertTrue(isset($types['Хардтейлы']));
    $this->assertTrue(isset($types['Двухподвесы']));

    $categories = Arr::indexBy($this->daoAssignment->getStructureElements($this->structureTables[3], array()), 'name');
    $this->assertTrue(isset($categories['Cube']));
    $this->assertTrue(isset($categories['Kross']));

    //$assignmentsTree = $this->assignmentBehavior->getAssignmentsTree(array());

    $assignments = Arr::indexBy($this->daoAssignment->getAssignmentsRaw(new CDbCriteria()), 'product_id');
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
    $paramsName = $this->daoParameter->getParametersNameByCriteria($criteria, false, 'name');

    $this->assertEquals('text', $paramsName['Вес']['type']);
    $this->assertEquals('checkbox', $paramsName['Размер']['type']);

    $variants = $this->daoParameter->getVariantsByAttributes(array(), false, 'param_id');
    $this->assertFalse(isset($variants[$paramsName['Вес']['id']]));

    $parameters = $this->daoParameter->getParametersByAttributes(array(), false, 'product_id');
    $parametersBikeCube = Arr::indexBy($parameters[$bikeCube['id']], 'param_id');

    $variantsSize = Arr::indexBy($variants[$paramsName['Размер']['id']], 'name');
    $this->assertEquals($parametersBikeCube[$paramsName['Размер']['id']]['variant_id'], $variantsSize['19']['id']);

    $this->assertEquals($parametersBikeCube[$paramsName['Вес']['id']]['value'], '10');
    $this->assertNull($parametersBikeCube[$paramsName['Вес']['id']]['variant_id']);

    $this->assertEquals($parametersBikeCube[$paramsName['Гуппировка по названию']['id']]['value'], 'значение 1');
    $this->assertNull($parametersBikeCube[$paramsName['Гуппировка по названию']['id']]['variant_id']);

    $paramsGroup = $this->daoParameter->getParameterGroupsByAttributes(array(''), false, 'name');
    $this->assertTrue(isset($paramsGroup['Общие']));
    $this->assertTrue(isset($paramsGroup['Велосипеды']));
    $this->assertTrue(isset($paramsGroup['Самокаты']));
    $this->assertTrue(isset($paramsGroup['Нованя группа']));

    $tshort = $products[9];
    $this->assertEquals('Футболка', $tshort['name']);

    $this->assertTrue(isset($partition['Каталог одежды']));
    $this->assertTrue(isset($sections['Одежда']));
    $this->assertTrue(isset($types['Футболки']));
    $this->assertTrue(isset($types['Майки']));
  }

  public function testMultiSection()
  {
    $products = $this->daoProduct->getProductsByAttributes(array(), false, 'id');
    unset($products['1000'], $products['2000'], $products['3000']);
    $this->assertEmpty($products);

    $assignmentsScooter = Arr::indexBy($this->daoAssignment->getAssignmentsRaw(new CDbCriteria()), 'product_id');
    unset($assignmentsScooter['1000'], $assignmentsScooter['2000']);
    $this->assertEmpty($assignmentsScooter);

    $this->makeImport();

    $products = $this->daoProduct->getProductsByAttributes(array(), false, 'id');

    $scooter2wheel = $products[6];
    $this->assertEquals('Самокат 2к', $scooter2wheel['name']);

    $sections = Arr::indexBy($this->daoAssignment->getStructureElements($this->structureTables[1], array()), 'name');
    $this->assertTrue(isset($sections['Самокаты']));

    $types = Arr::indexBy($this->daoAssignment->getStructureElements($this->structureTables[2], array()), 'name');
    $this->assertTrue(isset($types['Двухколесный']));
    $this->assertTrue(isset($types['Трехколесный']));

    $assignmentsScooter = Arr::indexBy($this->daoAssignment->getAssignmentsRaw(new CDbCriteria()), 'product_id');

    $assignmentScooterOne = Arr::get($assignmentsScooter[$scooter2wheel['id']], 0);
    $this->assertEquals($assignmentScooterOne[$this->structureFields[1]], $sections['Самокаты']['id']);
    $this->assertEquals($assignmentScooterOne[$this->structureFields[2]], $types['Двухколесный']['id']);

    $assignmentScooterTwo = Arr::get($assignmentsScooter[$scooter2wheel['id']], 1);
    $this->assertEquals($assignmentScooterTwo[$this->structureFields[1]], $sections['Самокаты']['id']);
    $this->assertEquals($assignmentScooterTwo[$this->structureFields[2]], $types['Трехколесный']['id']);

    $bikeScooter = $products[7];
    $this->assertEquals('Велосипед-самокат', $bikeScooter['name']);

    $assignmentsScooterBike = Arr::indexBy($this->daoAssignment->getAssignmentsRaw(new CDbCriteria()), 'product_id');

    $assignmentsScooterOne = Arr::get($assignmentsScooterBike[$bikeScooter['id']], 0);
    $this->assertEquals($assignmentsScooterOne[$this->structureFields[1]], $sections['Велосипеды']['id']);
    $this->assertEquals($assignmentsScooterOne[$this->structureFields[2]], $types['Хардтейлы']['id']);

    $assignmentsScooterTwo = Arr::get($assignmentsScooterBike[$bikeScooter['id']], 1);
    $this->assertEquals($assignmentsScooterTwo[$this->structureFields[1]], $sections['Самокаты']['id']);
    $this->assertEquals($assignmentsScooterTwo[$this->structureFields[2]], $types['Двухколесный']['id']);

    $assignmentsScooterThree = Arr::get($assignmentsScooterBike[$bikeScooter['id']], 2);
    $this->assertEquals($assignmentsScooterThree[$this->structureFields[1]], $sections['Самокаты']['id']);
    $this->assertEquals($assignmentsScooterThree[$this->structureFields[2]], $types['Трехколесный']['id']);

    $paramGroupParamsName = $this->daoParameter->getParameterNameByAttributes(array('name' => 'param_group'));
    $bikeScooterParameters = $this->daoParameter->getParametersByAttributes(array('product_id' => $bikeScooter['id'], 'param_id' => $paramGroupParamsName['id']), false, 'value');

    $this->assertEquals('вел', $bikeScooterParameters['вел']['value']);
    $this->assertEquals('сам', $bikeScooterParameters['сам']['value']);

    $bikeScooterSecond = $products[8];
    $this->assertEquals(2, count($assignmentsScooterBike[$bikeScooterSecond['id']]));
    $assignmentsScooterSecondOne = Arr::get($assignmentsScooterBike[$bikeScooterSecond['id']], 0);
    $this->assertEquals($assignmentsScooterSecondOne[$this->structureFields[1]], $sections['Самокаты']['id']);
    $this->assertEquals($assignmentsScooterSecondOne[$this->structureFields[2]], $types['Двухколесный']['id']);

    $assignmentsScooterSecondTwo = Arr::get($assignmentsScooterBike[$bikeScooterSecond['id']], 1);
    $this->assertEquals($assignmentsScooterSecondTwo[$this->structureFields[1]], $sections['Самокаты']['id']);
    $this->assertEquals($assignmentsScooterSecondTwo[$this->structureFields[2]], $types['Трехколесный']['id']);
  }

  public function testUpdateProducts()
  {
    $productsBeforeUpdate = $this->daoProduct->getProductsByAttributes(array(), false, 'id');
    $this->assertEquals('Елка зеленая', $productsBeforeUpdate['1000']['name']);

    $this->makeImport();

    $productsAfterUpdate = $this->daoProduct->getProductsByAttributes(array(), false, 'id');
    $this->assertEquals('Елка черная', $productsAfterUpdate['1000']['name']);
  }

  protected function makeImport()
  {
    $this->importManager->run();

    $this->structureTables = array();
    $this->structureRelation = array();
    $this->structureFields = array();

    foreach(array_keys($this->importConfig->getAggregatorConfig()->getAttributes(CsvAggregatorConfig::ASSIGNMENT_CONF_SECTION)->getConfigAttributes()) as $value)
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