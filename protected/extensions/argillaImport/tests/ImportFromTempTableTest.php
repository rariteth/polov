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
class ImportFromTempTableTest extends CDbTestCase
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
      'basePath' => $currentDir.'/fixtures/temporary'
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

  public function testImportProducts()
  {
    $this->makeImport();

    $products = Arr::indexBy($this->daoProduct->getProductsWithoutModifications(new CDbCriteria()), 'sync_id');

    $productBikeCube = $products['00000000-0000-0000-0000-000000000001'];
    $this->assertEquals('00000000-0000-0000-0000-000000000001', $productBikeCube['sync_id']);
//    $this->assertEquals('17110.00', $productBikeCube['price']);
//    $this->assertEquals('27958.00', $productBikeCube['price_old']);
    $this->assertEquals('Велосипед Cube AIM DISC 27.5 черный (2015)', $productBikeCube['name']);

    $productTrack = $products['00000000-0000-0000-0000-000000000002'];
    $this->assertEquals('00000000-0000-0000-0000-000000000002', $productTrack['sync_id']);
    $this->assertEquals('Беговая дорожка', $productTrack['name']);

    $productScooter = $products['00000000-0000-0000-0000-000000000003'];
    $this->assertEquals('00000000-0000-0000-0000-000000000003', $productScooter['sync_id']);
    $this->assertEquals('Самокат', $productScooter['name']);

    $productScooter2 = $products['00000000-0000-0000-0000-000000000004'];
    $this->assertEquals('00000000-0000-0000-0000-000000000004', $productScooter2['sync_id']);
    $this->assertEquals('Самокат2', $productScooter2['name']);

    $productBike3 = $products['00000000-0000-0000-0000-000000000005'];
    $this->assertEquals('00000000-0000-0000-0000-000000000005', $productBike3['sync_id']);
    $this->assertEquals('Велосипед3', $productBike3['name']);

    $productBikeScooter = $products['00000000-0000-0000-0000-000000000006'];
    $this->assertEquals('00000000-0000-0000-0000-000000000006', $productBikeScooter['sync_id']);
    $this->assertEquals('СамокатоВелосипед', $productBikeScooter['name']);

    $bikesCatalog = $this->daoAssignment->getStructureElement($this->structureTables[0], array('sync_id' => '00000000-1111-0001-0000-000000000000'));
    $this->assertEquals('Каталог Велосипедов', $bikesCatalog['name']);

    $bikes = $this->daoAssignment->getStructureElement($this->structureTables[1], array('sync_id' => '00000000-1111-0002-0000-000000000000'));
    $this->assertEquals('Велосипеды', $bikes['name']);

    $scooters = $this->daoAssignment->getStructureElement($this->structureTables[1], array('sync_id' => '00000000-1111-0006-0000-000000000000'));
    $this->assertEquals('Самокаты', $scooters['name']);

    $twoSuspension = $this->daoAssignment->getStructureElement($this->structureTables[2], array('sync_id' => '00000000-1111-0003-0000-000000000000'));
    $this->assertEquals('Двухподвесы', $twoSuspension['name']);

    $hardtails = $this->daoAssignment->getStructureElement($this->structureTables[2], array('sync_id' => '00000000-1111-0007-0000-000000000000'));
    $this->assertEquals('Хардтеилы', $hardtails['name']);

    $trainersCatalog = $this->daoAssignment->getStructureElement($this->structureTables[0], array('sync_id' => '00000000-1111-0004-0000-000000000000'));
    $this->assertEquals('Каталог Тренажеров', $trainersCatalog['name']);

    $cardio = $this->daoAssignment->getStructureElement($this->structureTables[1], array('sync_id' => '00000000-1111-0005-0000-000000000000'));
    $this->assertEquals('Кардио', $cardio['name']);

    $assignmentsTree = $this->daoAssignment->getAssignmentsTree(array());

    $assignmentsArray = array();
    foreach($assignmentsTree as $assignment)
    {
      $assignmentsArray[$assignment['src'].'_'.$assignment['src_id']] = $assignment['dst'].'_'.$assignment['dst_id'];
    }

    $tree1 = $assignmentsArray[$this->structureRelation[1].'_'.$bikes['id']];
    $treeParent1 = $this->structureRelation[0].'_'.$bikesCatalog['id'];
    $this->assertEquals($tree1, $treeParent1);

    $tree2 = $assignmentsArray[$this->structureRelation[2].'_'.$twoSuspension['id']];
    $treeParent2 = $this->structureRelation[1].'_'.$bikes['id'];
    $this->assertEquals($tree2, $treeParent2);

    $tree3 = $assignmentsArray[$this->structureRelation[1].'_'.$cardio['id']];
    $treeParent3 = $this->structureRelation[0].'_'.$trainersCatalog['id'];
    $this->assertEquals($tree3, $treeParent3);

    $tree4 = $assignmentsArray[$this->structureRelation[1].'_'.$scooters['id']];
    $treeParent4 = $this->structureRelation[0].'_'.$bikesCatalog['id'];
    $this->assertEquals($tree4, $treeParent4);

    $tree5 = $assignmentsArray[$this->structureRelation[2].'_'.$hardtails['id']];
    $treeParent5 = $this->structureRelation[1].'_'.$bikes['id'];
    $this->assertEquals($tree5, $treeParent5);

    $assignments = Arr::indexBy($this->daoAssignment->getAssignmentsRaw(new CDbCriteria()), 'product_id');

    $pa1 = $assignments[$productBikeCube['id']];
    $this->assertEquals($pa1[$this->structureFields[0]], $bikesCatalog['id']);
    $this->assertEquals($pa1[$this->structureFields[1]], $bikes['id']);
    $this->assertEquals($pa1[$this->structureFields[2]], $twoSuspension['id']);

    $pa2 = $assignments[$productTrack['id']];
    $this->assertEquals($pa2[$this->structureFields[0]], $trainersCatalog['id']);
    $this->assertEquals($pa2[$this->structureFields[1]], $cardio['id']);

    $pa3 = $assignments[$productScooter['id']];
    $this->assertEquals($pa3[$this->structureFields[0]], $bikesCatalog['id']);
    $this->assertEquals($pa3[$this->structureFields[1]], $scooters['id']);

    $pa4 = $assignments[$productScooter2['id']];
    $this->assertEquals($pa4[$this->structureFields[0]], $bikesCatalog['id']);
    $this->assertEquals($pa4[$this->structureFields[1]], $scooters['id']);

    $pa5 = $assignments[$productBike3['id']];
    $this->assertEquals($pa5[$this->structureFields[0]], $bikesCatalog['id']);
    $this->assertEquals($pa5[$this->structureFields[1]], $bikes['id']);
    $this->assertEquals($pa5[$this->structureFields[2]], $hardtails['id']);

    // множественная привязка
    $pa6 = $assignments[$productBikeScooter['id']];
    $this->assertEquals($pa6[0][$this->structureFields[0]], $bikesCatalog['id']);
    $this->assertEquals($pa6[0][$this->structureFields[1]], $scooters['id']);

    $this->assertEquals($pa6[1][$this->structureFields[0]], $bikesCatalog['id']);
    $this->assertEquals($pa6[1][$this->structureFields[1]], $bikes['id']);
    $this->assertEquals($pa6[1][$this->structureFields[2]], $hardtails['id']);


    $paramsGroup = $this->daoParameter->getParameterGroupsByAttributes(array(''), false, 'name');

    $criteria = new CDbCriteria();
    $criteria->compare('parent', '<>1');
    $paramsName = Arr::indexBy($this->daoParameter->getParametersNameByCriteria($criteria), 'sync_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);

    $paramFrameMaterial = Arr::indexBy($paramsName['00000000-0000-0000-0001-00000000000'], 'parent');
    $paramFrameMaterialGroupBike = $paramFrameMaterial[$paramsGroup['Каталог Велосипедов']['id']];
    $this->assertEquals('Материал_рамы', $paramFrameMaterialGroupBike['name']);
    $this->assertEquals('checkbox', $paramFrameMaterialGroupBike['type']);
    $this->assertEquals($paramsGroup['Каталог Велосипедов']['id'], $paramFrameMaterialGroupBike['parent']);

    $paramBrakes = Arr::indexBy($paramsName['00000000-0000-0000-0001-00000000001'], 'parent');
    $paramBrakesGroupBike = $paramBrakes[$paramsGroup['Каталог Велосипедов']['id']];
    $this->assertEquals('Тормоза', $paramBrakesGroupBike['name']);
    $this->assertEquals('checkbox', $paramBrakesGroupBike['type']);
    $this->assertEquals($paramsGroup['Каталог Велосипедов']['id'], $paramBrakesGroupBike['parent']);

    $paramModel = Arr::indexBy($paramsName['00000000-0000-0000-0001-00000000003'], 'parent');
    $paramModelGroupBike = $paramModel[$paramsGroup['Каталог Велосипедов']['id']];
    $this->assertEquals('Модель', $paramModelGroupBike['name']);
    $this->assertEquals('text', $paramModelGroupBike['type']);
    $this->assertEquals($paramsGroup['Каталог Велосипедов']['id'], $paramModelGroupBike['parent']);

    $paramDiameterWheel = Arr::indexBy($paramsName['00000000-0000-0000-0001-00000000004'], 'parent');
    $paramDiameterWheelGroupBike = $paramDiameterWheel[$paramsGroup['Каталог Велосипедов']['id']];
    $paramDiameterWheelGroupTrainer = $paramDiameterWheel[$paramsGroup['Каталог Тренажеров']['id']];
    $this->assertEquals('Диаметр_колеса', $paramDiameterWheelGroupBike['name']);
    $this->assertEquals('checkbox', $paramDiameterWheelGroupBike['type']);
    $this->assertEquals($paramsGroup['Каталог Велосипедов']['id'], $paramDiameterWheelGroupBike['parent']);

    $paramSex = Arr::indexBy($paramsName['00000000-0000-0000-0001-00000000005'], 'parent');
    $paramSex = $paramSex[$paramsGroup['Каталог Велосипедов']['id']];
    $this->assertEquals('Пол', $paramSex['name']);
    $this->assertEquals('checkbox', $paramSex['type']);
    $this->assertEquals($paramsGroup['Каталог Велосипедов']['id'], $paramSex['parent']);

    $variants = Arr::indexBy($this->daoParameter->getVariantsByAttributes([]), 'sync_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);
    $variantBrake = Arr::indexBy($variants['00000000-0000-0001-0000-00000000001'], 'param_id')[$paramBrakesGroupBike['id']];
    $this->assertEquals('Дисковые гидравлические', $variantBrake['name']);
    $this->assertEquals($paramBrakesGroupBike['id'], $variantBrake['param_id']);

    $variantAluminium = Arr::indexBy($variants['00000000-0000-0001-0000-00000000000'], 'param_id')[$paramFrameMaterialGroupBike['id']];
    $this->assertEquals('Алюминий', $variantAluminium['name']);
    $this->assertEquals($paramFrameMaterialGroupBike['id'], $variantAluminium['param_id']);

    $variant2_75 = Arr::indexBy($variants['00000000-0000-0001-0000-00000000003'], 'param_id')[$paramDiameterWheelGroupBike['id']];
    $this->assertEquals('27,5', $variant2_75['name']);
    $this->assertEquals($paramDiameterWheelGroupBike['id'], $variant2_75['param_id']);

    $variantMan = Arr::indexBy($variants['00000000-0000-0001-0000-00000000004'], 'param_id')[$paramSex['id']];
    $this->assertEquals('Мужской', $variantMan['name']);
    $this->assertEquals($paramSex['id'], $variantMan['param_id']);

    $variant26 = Arr::indexBy($variants['00000000-0000-0001-0000-00000000005'], 'param_id')[$paramDiameterWheelGroupBike['id']];
    $this->assertEquals('26', $variant26['name']);
    $this->assertEquals($paramDiameterWheelGroupBike['id'], $variant26['param_id']);

    $variant23 = Arr::indexBy($variants['00000000-0000-0001-0000-00000000006'], 'param_id');
    $variant23GroupBike = $variant23[$paramDiameterWheelGroupBike['id']];
    $this->assertEquals('23', $variant23GroupBike['name']);
    $this->assertEquals($paramDiameterWheelGroupBike['id'], $variant23GroupBike['param_id']);

    $parameters = $this->daoParameter->getParametersByAttributes(array(), false, 'product_id');
    $parametersBikeCube = Arr::indexBy($parameters[$productBikeCube['id']], 'param_id');
    $this->assertEquals($parametersBikeCube[$paramFrameMaterialGroupBike['id']]['variant_id'], $variantAluminium['id']);
    $this->assertEquals($parametersBikeCube[$paramBrakesGroupBike['id']]['variant_id'], $variantBrake['id']);

    //text
    $this->assertEquals($parametersBikeCube[$paramModelGroupBike['id']]['value'], 'AIM DISC 27.5');
    $this->assertNull($parametersBikeCube[$paramModelGroupBike['id']]['variant_id']);

    $variantsBikeCube = Arr::indexBy($parametersBikeCube[$paramDiameterWheelGroupBike['id']], 'variant_id');
    $this->assertTrue(isset($variantsBikeCube[$variant2_75['id']]));
    $this->assertTrue(isset($variantsBikeCube[$variant26['id']]));
    $this->assertTrue(isset($variantsBikeCube[$variant23GroupBike['id']]));

    $this->assertEquals($parametersBikeCube[$paramSex['id']]['variant_id'], $variantMan['id']);

    $paramFeature = Arr::indexBy($paramsName['00000000-0000-0000-0001-00000000007'], 'parent')[$paramsGroup['Каталог Тренажеров']['id']];
    $this->assertEquals($paramFeature['parent'], $paramsGroup['Каталог Тренажеров']['id']);

    $variant23GroupTrainer = $variant23[$paramDiameterWheelGroupTrainer['id']];
    $parametersTrack = Arr::indexBy($parameters[$productTrack['id']], 'param_id');
    $this->assertEquals($parametersTrack[$paramDiameterWheelGroupTrainer['id']]['variant_id'], $variant23GroupTrainer['id']);
    $this->assertEquals($parametersTrack[$paramFeature['id']]['value'], 'простая установка');

    $this->assertTrue(empty($this->logger->testLog['warning']));
    $this->assertTrue(empty($this->logger->testLog['error']));
  }

  public function testImportOffers()
  {
    $this->makeImport();

    $offer = new DaoOffer();

    $offers = $offer->getOffersByAttributes(array(), false, 'sync_id');
    $offerBlack = $offers['00000000-0000-0000-0000-000000000005#00000000-0000-0000-0000-50000000001'];
    $this->assertEquals('Велосипед3 черный', $offerBlack['name']);
    $this->assertEquals('10000.00', $offerBlack['price']);

    $offerBlue = $offers['00000000-0000-0000-0000-000000000005#00000000-0000-0000-0000-50000000002'];
    $this->assertEquals('Велосипед3 синий', $offerBlue['name']);
    $this->assertEquals('12000.00', $offerBlue['price']);
    $this->assertEquals('15000.00', $offerBlue['price_old']);

    $offerParam = new DaoOfferParameter();

    $paramsGroup = $this->daoParameter->getParameterGroupsByAttributes(array(''), false, 'name');

    $criteria = new CDbCriteria();
    $criteria->compare('parent', '<>1');
    $criteria->compare('parent', '>=16'); // костыль для параметров прежложений
    $paramsName = $this->daoParameter->getParametersNameByCriteria($criteria, false, 'sync_id');

    $paramModel = $paramsName['00000000-0000-0000-0001-00000000003'];
    //$paramModel = $paramsNameModel[$paramsGroup['Общие']['id']];
    $this->assertEquals('Модель', $paramModel['name']);
    $this->assertEquals('text', $paramModel['type']);

    $paramNameIdList = Arr::extractColumns($paramsName, 'id');
    $variants = $this->daoParameter->getVariantsByAttributes(array('param_id' => $paramNameIdList), false, 'sync_id');
    $offerParams = $offerParam->getParametersByAttributes(array(), false, 'offer_id');
    $offerBlackParams = Arr::indexBy($offerParams[$offerBlack['id']], 'param_id');
    $this->assertEquals('велосипед3 черный модель', $offerBlackParams[$paramModel['id']]['value']);

    $paramFrameMaterial = $paramsName['00000000-0000-0000-0001-00000000000'];
    //$paramFrameMaterialCommon = $paramFrameMaterial[$paramsGroup['Общие']['id']];
    $this->assertEquals('Материал_рамы', $paramFrameMaterial['name']);
    $this->assertEquals('checkbox', $paramFrameMaterial['type']);

    $variantAluminium = $variants['00000000-0000-0001-0000-00000000000'];

    $this->assertEquals('Алюминий', $variantAluminium['name']);
    $this->assertEquals($paramFrameMaterial['id'], $variantAluminium['param_id']);
    $this->assertEquals($variantAluminium['id'], $offerBlackParams[$paramFrameMaterial['id']]['variant_id']);

    $paramBrakes = $paramsName['00000000-0000-0000-0001-00000000001'];
    $this->assertEquals('Тормоза', $paramBrakes['name']);
    $this->assertEquals('checkbox', $paramBrakes['type']);

    $variantBrake = $variants['00000000-0000-0001-0000-00000000001'];
    $this->assertEquals('Дисковые гидравлические', $variantBrake['name']);
    $this->assertEquals($paramBrakes['id'], $variantBrake['param_id']);
    $this->assertEquals($variantBrake['id'], $offerBlackParams[$paramBrakes['id']]['variant_id']);
  }

  public function testUpdateProducts()
  {
    // before import
    $products = Arr::indexBy($this->daoProduct->getProductsWithoutModifications(new CDbCriteria()), 'sync_id');
    $product = $products['00000000-0000-0000-0000-000000001000'];
    $this->assertEquals('00000000-0000-0000-0000-000000001000', $product['sync_id']);
    $this->assertEquals('Елка зеленая', $product['name']);
    $this->assertEquals('', $product['articul']);

    $assignments = Arr::indexBy($this->daoAssignment->getAssignmentsRaw(new CDbCriteria()), 'product_id');
    $this->assertEquals(1, $assignments['1000']['partition_id']);
    $this->assertEquals(1, $assignments['1000']['section_id']);

    $parameters = $this->daoParameter->getParametersByAttributes(array(), false, 'product_id');
    $parameters = Arr::indexBy($parameters[$product['id']], 'param_id');
    $this->assertEquals(null, $parameters[4]['variant_id']);
    $this->assertEquals(100, $parameters[4]['value']);

    $this->assertEquals(1, $parameters[5]['variant_id']);
    $this->assertEquals(null, $parameters[5]['value']);

    $variantsHandlebar = $this->daoParameter->getVariantsByAttributes(array(), false, 'id');
    $this->assertEquals('V образный', $variantsHandlebar[2]['name']);

    $this->makeImport();

    // after import
    $products = Arr::indexBy($this->daoProduct->getProductsWithoutModifications(new CDbCriteria()), 'sync_id');
    $product = $products['00000000-0000-0000-0000-000000001000'];
    $this->assertEquals('00000000-0000-0000-0000-000000001000', $product['sync_id']);
    $this->assertEquals('Елка черная', $product['name']);
    $this->assertEquals('50000', $product['articul']);

    $assignments = Arr::indexBy($this->daoAssignment->getAssignmentsRaw(new CDbCriteria()), 'product_id');
    $this->assertEquals(1, $assignments['1000']['partition_id']);
    $this->assertEquals(1, $assignments['1000']['section_id']);

    $parameters = $this->daoParameter->getParametersByAttributes(array(), false, 'product_id');
    $parameters = Arr::indexBy($parameters[$product['id']], 'param_id');
    $this->assertEquals($parameters[4]['variant_id'], null);
    $this->assertEquals($parameters[4]['value'], 500);

    $variantsHandlebar = $this->daoParameter->getVariantsByAttributes(array(), false, 'sync_id');
    $variants = Arr::indexBy($parameters[5], 'variant_id');

    $this->assertTrue(isset($variants[$variantsHandlebar['00000000-0000-0001-0000-00000000007']['id']]));
    $this->assertTrue(isset($variants[$variantsHandlebar['00000000-0000-0001-0000-00000000008']['id']]));
    $this->assertEquals(2, count($variants));

    $this->assertEquals('T образный', $variantsHandlebar['00000000-0000-0001-0000-00000000007']['name']);
    $this->assertEquals('Z образный', $variantsHandlebar['00000000-0000-0001-0000-00000000008']['name']);
  }

  public function testUpdateOffers()
  {
    $offer = new DaoOffer();

    $offers = $offer->getOffersByAttributes(array(), false, 'sync_id');
    $offerSmall = $offers['00000000-0000-0000-0000-000000001000#00000000-0000-0000-0000-50000001000'];
    $this->assertEquals('Елка молодая', $offerSmall['name']);
    $this->assertEquals('4000.00', $offerSmall['price']);
    $this->assertEquals('6000.00', $offerSmall['price_old']);
    $this->assertEquals('7000', $offerSmall['articul']);

/*  $offerParam = new DaoOfferParameter();
    $paramsGroup = $this->daoParameter->getParameterGroupsByAttributes(array(''), false, 'name');
    $criteria = new CDbCriteria();
    $criteria->compare('parent', '<>1');
    $paramsName = $this->daoParameter->getParametersNameByCriteria($criteria, false, 'sync_id');
    $paramsNameModel = Arr::indexBy($paramsName['00000000-0000-0000-0001-00000000003'], 'parent');
    $paramModel = $paramsNameModel[$paramsGroup['Общие']['id']];
    $this->assertEquals('Модель', $paramModel['name']);
    $this->assertEquals('text', $paramModel['type']);*/

    $this->makeImport();

    //after update
    $offers = $offer->getOffersByAttributes(array(), false, 'sync_id');
    $offerSmall = $offers['00000000-0000-0000-0000-000000001000#00000000-0000-0000-0000-50000001000'];
    $this->assertEquals('Елка потрепанная', $offerSmall['name']);
    $this->assertEquals('4000.00', $offerSmall['price']);
    $this->assertEquals('6000.00', $offerSmall['price_old']);
    $this->assertEquals('7005', $offerSmall['articul']);
  }

  public function testDeleteProduct()
  {
    // before import
    $products = Arr::indexBy($this->daoProduct->getProductsWithoutModifications(new CDbCriteria()), 'sync_id');
    $product = $products['00000000-0000-0000-0000-000000001001'];
    $this->assertEquals('00000000-0000-0000-0000-000000001001', $product['sync_id']);
    $this->assertEquals('Дуб', $product['name']);
    $this->assertEquals('', $product['articul']);

    $this->makeImport();

    $products = Arr::indexBy($this->daoProduct->getProductsWithoutModifications(new CDbCriteria()), 'sync_id');
    $this->assertTrue(!isset($products['00000000-0000-0000-0000-000000001001']));
  }

  public function testDeleteOffer()
  {
    $offer = new DaoOffer();
    $offers = $offer->getOffersByAttributes(array(), false, 'id');

    $this->assertTrue(isset($offers['2000']));
    $this->assertTrue(isset($offers['3000']));

    $this->makeImport();

    $offers = $offer->getOffersByAttributes(array(), false, 'id');
    $this->assertTrue(!isset($offers['2000']));
    $this->assertTrue(!isset($offers['3000']));
  }

  public function testUpdateAssignments()
  {
    //$this->assertFalse(true);

    // before import
    $products = Arr::indexBy($this->daoProduct->getProductsWithoutModifications(new CDbCriteria()), 'sync_id');
    $product = $products['p-sync-id-4'];
    $this->assertEquals('Снегокат', $product['name']);

    $assignments = Arr::indexBy($this->daoAssignment->getAssignmentsRaw(new CDbCriteria()), 'product_id');
    $this->assertEquals(1, $assignments['4000']['partition_id']);
    $this->assertEquals(1, $assignments['4000']['section_id']);

    $this->makeImport();

    $products = Arr::indexBy($this->daoProduct->getProductsWithoutModifications(new CDbCriteria()), 'sync_id');
    $product = $products['p-sync-id-4'];
    $this->assertEquals('Снегокат', $product['name']);

    $assignments = Arr::indexBy($this->daoAssignment->getAssignmentsRaw(new CDbCriteria()), 'product_id');
    $this->assertEquals(2, $assignments['4000']['partition_id']);
    $this->assertEquals(2, $assignments['4000']['section_id']);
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