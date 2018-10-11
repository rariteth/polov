<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

use argilla\import\product\handler\ProductHandler;
use argilla\import\product\handler\StructureHandler;
use PHPUnit\Framework\TestCase;

use argilla\import\product\repository\StructureRepository;

class ProductImportTest extends TestCase
{
  /**
   * @var StructureRepository
   */
  protected $repository;

  /**
   * @var DaoProduct
   */
  protected $daoProduct;

  /**
   * @var DaoCommon
   */
  protected $daoSize;

  /**
   * @var DaoCommon
   */
  protected $daoUnit;

  /**
   * @var DaoAssignment
   */
  protected $daoStructure;

  /**
   * @var DaoCommon
   */
  protected $daoCurrency;

  public function setUp()
  {
    parent::setUp();

    $this->repository = new StructureRepository();

    $this->daoProduct = new DaoProduct();

    $this->dao = new DaoAssignment();

    $this->daoSize = new DaoCommon('{{product_size_dictionary}}');

    $this->daoUnit = new DaoCommon('{{product_unit}}');

    $this->daoStructure = new DaoAssignment();

    $this->daoCurrency = new DaoCommon('{{product_currency}}');
  }

  /**
   * @throws Exception
   */
  public function testProductHandlerInsert()
  {
    $product = $this->daoProduct->getProductsByAttributes(['sync_id' => 'HT000056413']);
    $this->assertEmpty($product);

    $units = $this->daoUnit->getAll();
    $this->assertEmpty($units);

    $sizes = $this->daoSize->getAll();
    $this->assertEmpty($sizes);

    $bundle = new \argilla\core\reader\Bundle();
    $bundle->addItem(['Англия/1838 Wallcoverings/Avington',	'',	'Руб',	'10.05',	'1602-101-05',	'6600.73',	'1',	'рул.',	'HT000056413',	'0.52',	'53',	'м.',	'м.',	'см.', '', 3]);

    $product = new ProductHandler();
    $commandList = $product->createCommandList($bundle);

    $commandManager = new \argilla\core\command\CommandManager();
    $commandManager->setCommandList($commandList);
    $commandManager->run();

    $product = $this->daoProduct->getProductByAttributes(['sync_id' => 'HT000056413']);
    $this->assertNotEmpty($product);

    $this->assertEquals($product['id'], 3);
    $this->assertEquals($product['price_raw'], '6600.73');
    $this->assertEquals($product['novelty'], 1);

    $sizes = $this->daoSize->getAll();
    $this->assertEquals($sizes[0]['name'], 'м.');
    $this->assertEquals($sizes[1]['name'], 'см.');
    $this->assertCount(2, $sizes);

    $units = $this->daoUnit->getAll();
    $this->assertEquals($units[0]['name'], 'рул.');
    $this->assertCount(1, $units);
    
  }

  public function testProductHandlerGenerateUniqueUrl()
  {
    $this->daoProduct->insertProduct([
      'id' => 1,
      'sync_id' => 'test_sync_id',
      'url' => 'test_url',
      'name' => 'Тестовый продукт',
    ]);

    $product = $this->daoProduct->getProductsByAttributes(['sync_id' => 'test_sync_id']);
    $this->assertNotEmpty($product);

    $bundle = new \argilla\core\reader\Bundle();
    $bundle->addItem(['Англия/1838 Wallcoverings/Avington',	'',	'Руб',	'10.05',	'test_url',	'6600.73',	'1',	'рул.',	'HT000056413',	'0.52',	'53',	'м.',	'м.',	'см.', '', 3]);

    $product = new ProductHandler();
    $commandList = $product->createCommandList($bundle);

    $commandManager = new \argilla\core\command\CommandManager();
    $commandManager->setCommandList($commandList);
    $commandManager->run();

    $product = $this->daoProduct->getProductByAttributes(['sync_id' => 'HT000056413']);
    $this->assertNotEmpty($product);

    $this->assertNotEquals($product['url'], 'test_url');
  }

  public function testStructureHandlerInsert()
  {
    $this->daoProduct->insertProduct(['id' => 1, 'sync_id' => 'HT000056413', 'name' => 'test', 'visible' => 1]);

    $assignments = $this->daoStructure->getAssignmentsRaw(new \CDbCriteria());
    $this->assertEmpty($assignments);
    $assignmentsTree = $this->daoStructure->getAssignmentsTree([]);
    $this->assertEmpty($assignmentsTree);
    $countyList = $this->daoStructure->getStructureElements('{{product_country}}', []);
    $this->assertEmpty($countyList);
    $categoryList = $this->daoStructure->getStructureElements('{{product_category}}', []);
    $this->assertEmpty($categoryList);
    $collectionList = $this->daoStructure->getStructureElements('{{product_collection}}', []);
    $this->assertEmpty($collectionList);

    $bundle = new \argilla\core\reader\Bundle();
    $bundle->addItem(['Англия/1838 Wallcoverings/Avington',	'',	'Руб',	'10.05',	'1602-101-05',	'6600',	'1',	'рул.',	'HT000056413',	'0.52',	'53',	'м.',	'м.',	'см.']);

    $product = new StructureHandler();
    $commandList = $product->createCommandList($bundle);

    $commandManager = new \argilla\core\command\CommandManager();
    $commandManager->setCommandList($commandList);
    $commandManager->run();

    $countyList = $this->daoStructure->getStructureElements('{{product_country}}', []);
    $this->assertEquals($countyList[0]['name'], 'Англия');
    $categoryList = $this->daoStructure->getStructureElements('{{product_category}}', []);
    $this->assertEquals($categoryList[0]['name'], '1838 Wallcoverings');
    $collectionList = $this->daoStructure->getStructureElements('{{product_collection}}', []);
    $this->assertEquals($collectionList[0]['name'], 'Avington');

    $assignments = $this->daoStructure->getAssignmentsRaw(new \CDbCriteria());
    $this->assertNotEmpty($assignments);
    $assignmentsTree = $this->daoStructure->getAssignmentsTree([]);
    $this->assertNotEmpty($assignmentsTree);
  }

  /**
   * @throws Exception
   */
  public function testProductHandlerUpdate()
  {
    $this->daoProduct->insertProduct([
      'id' => 1,
      'sync_id' => 'test_sync_id',
      'url' => 'test_url',
      'name' => 'Тестовый продукт',
      'currency_id' => 1,
      'price_raw' => '10',
      'novelty' => 0,
    ]);

    $this->daoCurrency->insert([
      'id' => 1,
      'name' => 'Руб'
    ]);

    $product = $this->daoProduct->getProductsByAttributes(['sync_id' => 'test_sync_id']);
    $this->assertNotEmpty($product);

    $units = $this->daoUnit->getAll();
    $this->assertEmpty($units);

    $sizes = $this->daoSize->getAll();
    $this->assertEmpty($sizes);

    $bundle = new \argilla\core\reader\Bundle();
    $bundle->addItem(['Англия/1838 Wallcoverings/Avington',	'',	'',	'10.05',	'1602-101-05',	'20.98',	'1',	'рул.',	'test_sync_id',	'0.52',	'53',	'м.',	'м.',	'см.', '']);

    $product = new ProductHandler();
    $commandList = $product->createCommandList($bundle);

    $commandManager = new \argilla\core\command\CommandManager();
    $commandManager->setCommandList($commandList);
    $commandManager->run();

    $product = $this->daoProduct->getProductByAttributes(['sync_id' => 'test_sync_id']);
    $this->assertNotEmpty($product);

    $this->assertEquals($product['id'], 1);
    $this->assertEquals($product['price_raw'], '20.98');
    $this->assertEquals($product['name'], '1602-101-05');
    $this->assertEquals($product['currency_id'], 0);
    $this->assertEquals($product['novelty'], 0);
    $this->assertEquals($product['url'], 'test_url');

    $sizes = $this->daoSize->getAll();
    $this->assertEquals($sizes[0]['name'], 'м.');
    $this->assertEquals($sizes[1]['name'], 'см.');
    $this->assertCount(2, $sizes);

    $units = $this->daoUnit->getAll();
    $this->assertEquals($units[0]['name'], 'рул.');
    $this->assertCount(1, $units);
  }

  public function dataGenerator()
  {
    $data = [];
    $data[] = [
      'Канада/AURA/Deauville',
      '',
      'collection',
     '1',
      'от 4 недель',
      '0',
      '0',
      '0',
      '0'
    ];

    foreach($data as $item)
    {
      yield $item;
    }
  }

  /**
   * @throws CDbException
   * @throws WarningException
   */
  public function tearDown()
  {
    parent::tearDown(); // TODO: Change the autogenerated stub

    $clearTable = new \argilla\core\db\ClearTable();
    $clearTable->setTablesList([
      '{{product}}',
      '{{product_assignment}}',
      '{{product_tree_assignment}}',
      '{{product_year}}',
      '{{product_region}}',
      '{{product_district}}',
      '{{product_type}}',
      '{{product_country}}',
      '{{product_category}}',
      '{{product_collection}}',
      '{{product_partition}}',
      '{{product_section}}',
      '{{product_unit}}',
      '{{product_size_dictionary}}',
      '{{product_currency}}',
    ]);
    $clearTable->clear();
  }


}