<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ImportServiceTest extends \PHPUnit\Framework\TestCase
{
  /**
   * @var \oboima\import\ImportService
   */
  private $importService;

  /**
   * @var DaoProduct
   */
  private $daoProduct;

  /**
   * @var DaoAssignment
   */
  private $daoStructure;

  /**
   * @var DaoParameter
   */
  private $daoParam;

  private $tempDir;

  public function setUp()
  {
    parent::setUp();

    $this->importService = new \oboima\import\ImportService();

    $path = 'protected/extensions/oboima/test/resources';
    $this->importService->productCsvFilePath = $path.DIRECTORY_SEPARATOR.'product.csv';
    $this->importService->productImageCsvFilePath = $path.DIRECTORY_SEPARATOR.'product_images.csv';
    $this->importService->productParameterJsonPath = $path;
    $this->importService->productImageSourcePath = 'protected/extensions/import/test/resources/original';
    $this->importService->productImageTargetPath = $path.'/tmp';

    $this->importService->collectionCsvFilePath = $path.DIRECTORY_SEPARATOR.'collection.csv';
    $this->importService->collectionImageCsvFilePath = $path.DIRECTORY_SEPARATOR.'collection_images.csv';
    $this->importService->collectionImageSourcePath = 'protected/extensions/import/test/resources/original';
    $this->importService->collectionImageTargetPath = $path.'/tmp';

    $this->daoProduct = new DaoProduct();
    $this->daoStructure  = new DaoAssignment();
    $this->daoParam = new DaoParameter();

    $this->tempDir = __DIR__.'/../resources/tmp';

    mkdir($this->tempDir, 0777);
    chmod($this->tempDir, 0777);

    $this->importService->prepareImport();
  }

  /**
   * @throws CException
   */
  public function testImportCollections()
  {
    $this->daoStructure->insertStructureElement('{{product_collection}}', [
      'id' => 1,
      'name' => 'Avington',
      'sync_id' => mb_strtolower("Англия/1838 Wallcoverings/Avington")
    ]);

    $collection = $this->daoStructure->getStructureElement('{{product_collection}}', ['id' => 1]);

    $this->assertEmpty($collection['delivery_time']);

    $this->assertFileNotExists($this->tempDir.'/test2.jpg');

    $this->importService->importCollection();

    $collection = $this->daoStructure->getStructureElement('{{product_collection}}', ['id' => 1]);

    $this->assertEquals($collection['delivery_time'], 'от 4 недель');

    $this->assertFileExists($this->tempDir.'/test2.jpg');
  }

  /**
   * @throws CException
   * @throws ReflectionException
   * @throws \argilla\core\csv\OpenFileException
   */
  public function testImportProducts()
  {
    $products = $this->daoProduct->getProductsByAttributes([]);
    $this->assertEmpty($products);

    $assignments = $this->daoStructure->getAssignmentsRaw(new CDbCriteria());
    $this->assertEmpty($assignments);

    $parameters = $this->daoParam->getParametersByAttributes([]);
    $this->assertEmpty($parameters);

    $this->assertFileNotExists($this->tempDir.'/test1.jpg');

    $this->importService->importProduct();

    $products = $this->daoProduct->getProductsByAttributes([]);
    $this->assertNotEmpty($products);

    $assignments = $this->daoStructure->getAssignmentsRaw(new CDbCriteria());
    $this->assertNotEmpty($assignments);

    $parameters = $this->daoParam->getParametersByAttributes([]);
    $this->assertNotEmpty($parameters);

    $this->assertFileExists($this->tempDir.'/test1.jpg');
  }

  /**
   * @throws CException
   */
  public function testImportProductsNoData()
  {
    $path = 'protected/extensions/oboima/test';
    $this->importService->productCsvFilePath = $path.DIRECTORY_SEPARATOR.'product.csv';
    $this->importService->productImageCsvFilePath = $path.DIRECTORY_SEPARATOR.'product_images.csv';
    $this->importService->productParameterJsonPath = $path;
    $this->importService->productImageSourcePath = 'protected/extensions/import/test/resources/original';
    $this->importService->productImageTargetPath = $path;

    $this->importService->importProduct();

    $processStorage = new \argilla\core\process\component\ProcessFileStorage('ImportProduct');
    $status = $processStorage->extractProcessStatus();
    $this->assertEquals($status->getTextStatus(), 'Импорт завершен');

  }

  /**
   * @throws CDbException
   * @throws WarningException
   */
  public function tearDown()
  {
    parent::tearDown();

    $clearTable = new \argilla\core\db\ClearTable();
    $clearTable->setTablesList([
      'product',
      'product_assignment',
      'product_tree_assignment',
      'product_partition',
      'product_country',
      'product_category',
      'product_collection',
      'product_param',
      'product_param_name',
      'product_param_variant',
    ]);
    $clearTable->clear();

    $path = realpath(__DIR__.'/../../../../runtime/process');

    $productProcess = $path.DIRECTORY_SEPARATOR.'ImportProduct.process';
    $collectionProcess = $path.DIRECTORY_SEPARATOR.'ImportCollection.process';
    if( file_exists($productProcess) )
      unlink($productProcess);

    if( file_exists($collectionProcess) )
      unlink($collectionProcess);

    array_map( "unlink", glob( $this->tempDir.'/*' ) );
    rmdir($this->tempDir);
  }
}