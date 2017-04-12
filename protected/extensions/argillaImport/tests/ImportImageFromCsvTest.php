<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.ImportManager');
Yii::import('frontend.extensions.argillaImport.tests.components.DummyConsoleFileLogger');

Yii::import('frontend.extensions.argillaImport.importFromCsv.*');
Yii::import('frontend.extensions.argillaImport.importFromCsv.config.*');
Yii::import('frontend.extensions.argillaImport.importFromCsv.components.*');
Yii::import('frontend.extensions.argillaImport.tests.config.*');

Yii::import('frontend.extensions.argillaImport.importImageFromCsv.*');
Yii::import('frontend.extensions.argillaImport.importImageFromCsv.config.*');
Yii::import('frontend.extensions.argillaImport.importImageFromCsv.components.*');

Yii::import('frontend.extensions.argillaImport.components.base.*');
Yii::import('frontend.extensions.argillaImport.components.base.logClass.*');

Yii::import('frontend.share.components.dao.*');
class ImportImageFromCsvTest extends CDbTestCase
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
   * @var DummyConsoleFileLogger
   */
  protected $logger;

  protected $testSourceDir;

  protected $testOutDir;

  /**
   * @var ImportManager $import
   */
  protected $import;

  /**
   * @var DaoProductImage
   */
  protected $daoImage;

  public function setUp()
  {
    $currentDir = dirname(__FILE__);

    $fixtureManager = Yii::createComponent(array(
      'class' => 'SFixtureManager',
      'basePath' => $currentDir.'/fixtures/image'
    ));
    Yii::app()->setComponent('fixture', $fixtureManager, false);

    $currentDir = dirname(__FILE__);

    $basePath = GlobalConfig::instance()->rootPath;
    $this->testSourceDir = $basePath.'/f/product/testSrc';
    $this->testOutDir = $basePath.'/f/product/testOutput';

    CFileHelper::createDirectory($this->testSourceDir);
    CFileHelper::createDirectory($this->testOutDir);
    CFileHelper::copyDirectory($currentDir.'/files/images', $this->testSourceDir);

    $this->logger = new DummyConsoleFileLogger('test.log');

    $this->daoImage = new DaoProductImage();

    $importConfig = new TestCsvImageImportConfig($this->logger);
    $mock = $this->getMock('ImportImageFromCsv', ['createConfig'], [$this->logger]);
    $mock->expects($this->once())->method('createConfig')->will(
      $this->returnValue($importConfig)
    );
    $this->import = new ImportManager($mock);

    parent::setUp();
  }

  public function testWriteNewData()
  {
    $this->import->run();

    $this->assertTrue(empty($this->logger->testLog['error']));
    $this->assertTrue(empty($this->logger->testLog['warning']));

    $images = $this->daoImage->getImagesByAttributes(array(), false, 'parent');

    $this->assertEquals($images[1]['name'], 'test_file01.jpg');
    $this->assertEquals($images[1]['type'], 'main');
    $this->assertTrue(file_exists($this->testOutDir.'/test_file01.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/pre_test_file01.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/big_test_file01.jpg'));

    $this->assertEquals($images[2]['name'], 'test_file02.jpg');
    $this->assertEquals($images[2]['type'], 'main');
    $this->assertTrue(file_exists($this->testOutDir.'/test_file02.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/pre_test_file02.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/big_test_file02.jpg'));

/*    $this->assertEquals($images[4]['name'], 'big_size.jpg');
    $this->assertEquals($images[4]['type'], 'main');
    $this->assertTrue(file_exists($this->testOutDir.'/big_size.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/pre_big_size.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/big_big_size.jpg'));*/

    $this->assertEquals($images[5]['name'], 'generiruemoe_imya.jpg');
    $this->assertEquals($images[5]['type'], 'main');
    $this->assertTrue(file_exists($this->testOutDir.'/generiruemoe_imya.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/pre_generiruemoe_imya.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/big_generiruemoe_imya.jpg'));

  }

  /*  public function testRenameFile()
  {
    $data = array(
      1 => array(
        array(
          'file' => 'test_file01.jpg',
          'rowIndex' => '1'
        ),
        array(
          'file' => 'test_file02.jpg',
          'rowIndex' => '1'
        )
      ),
      2 => array(
        array(
          'file' => 'test_file01.jpg',
          'rowIndex' => '2'
        )
      )
    );

    $this->imageWriter->actionWithExistingRecord = ImageWriter::DB_ACTION_EXISTING_RECORD_SKIP_SILENT;
    $this->imageWriter->actionWithSameFiles = ImageWriter::FILE_ACTION_RENAME_NEW_FILE;

    $this->assertNull(BProductImg::model()->findByAttributes(array('parent' => 2)));

    $this->imageWriter->writeAll($data);

    $logger = $this->getLogger();

    $this->assertTrue(empty($logger->testLog['error']));
    $this->assertTrue(empty($logger->testLog['warning']));

    $this->assertTrue(file_exists($this->testOutDir.'/test_file01.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/pre_test_file01.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/big_test_file01.jpg'));

    $this->assertTrue(file_exists($this->testOutDir.'/test_file02.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/pre_test_file02.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/big_test_file02.jpg'));

    $this->assertNotNull(BProductImg::model()->findByAttributes(array('parent' => 1, 'name' => 'test_file01.jpg', 'type' => 'main')));
    $this->assertNotNull(BProductImg::model()->findByAttributes(array('parent' => 1, 'name' => 'test_file02.jpg', 'type' => 'gallery')));

    $record = BProductImg::model()->findByAttributes(array('parent' => 2));

    $this->assertNotNull($record);

    $fileName = $record['name'];

    $this->assertTrue(file_exists($this->testOutDir.'/'.$fileName));
    $this->assertTrue(file_exists($this->testOutDir.'/pre_'.$fileName));
    $this->assertTrue(file_exists($this->testOutDir.'/big_'.$fileName));

    $this->assertEquals($images[3]['name'], 'test_file03.jpg');
    $this->assertEquals($images[3]['parent'],2);
    $this->assertEquals($images[3]['type'], 'main');
    $this->assertTrue(file_exists($this->testOutDir.'/test_file03.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/pre_test_file03.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/big_test_file03.jpg'));
  }*/

  public function tearDown()
  {
    CFileHelper::removeDirectory($this->testSourceDir);
    CFileHelper::removeDirectory($this->testOutDir);

    parent::tearDown();
  }
}