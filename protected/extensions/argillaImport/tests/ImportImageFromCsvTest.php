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
   * @var DummyConsoleFileLogger
   */
  protected $logger;

  protected $testSourceDir;

  protected $testOutDir;

  /**
   * @var CsvImageWriter $imageWriter
   */
  protected $imageWriter;

  public function setUp()
  {
    $currentDir = dirname(__FILE__);

    $fixtureManager = Yii::createComponent(array(
      'class' => 'SFixtureManager',
      'basePath' => $currentDir.'/fixtures/image'
    ));
    Yii::app()->setComponent('fixture', $fixtureManager, false);

/*    $imageWriter = new ImageWriter(new DummyConsoleFileLogger('test'), 'f/product/testSrc', 'f/product/testOutput');

    $imageWriter->uniqueAttribute = 'id';
    $imageWriter->clear = false;
    $imageWriter->clearTables = array('{{product_img}}');
    $imageWriter->defaultJpegQuality = 95;
    $imageWriter->phpThumbErrorExceptionToWarning = true;

    */

    $currentDir = dirname(__FILE__);

    $basePath = GlobalConfig::instance()->rootPath;
    $this->testSourceDir = $basePath.'/f/product/testSrc';
    $this->testOutDir = $basePath.'/f/product/testOutput';

    CFileHelper::createDirectory($this->testSourceDir);
    CFileHelper::createDirectory($this->testOutDir);
    CFileHelper::copyDirectory($currentDir.'/files', $this->testSourceDir);

    $writerConfig = new CsvImageWriterConfig();
    $writerConfig->setUniqueAttribute('sync_id');
    $writerConfig->setUploadPath('f/product/testOutput');

    $writerConfig->addPreview('origin', 4500, 4500);
    $writerConfig->addPreview('big', 1000, 500);
    $writerConfig->addPreview('pre', 300, 150);
    $writerConfig->addPreview('small', 85, 45);

    $writerConfig->setActionWithSameFiles(CsvImageWriterConfig::FILE_ACTION_RENAME_NEW_FILE);
    $writerConfig->setActionWithExistingRecord(CsvImageWriterConfig::DB_ACTION_EXISTING_RECORD_SKIP_WITH_WARNING);

    $this->logger = new DummyConsoleFileLogger('test.log');
    $this->imageWriter = new CsvImageWriter($this->logger);
    $this->imageWriter->setConfig($writerConfig);

    parent::setUp();
  }

  public function testWriteNewData()
  {
    $array = array();

    $this->imageWriter->writeData($array);

    $this->assertTrue(empty($this->logger->testLog['error']));
    $this->assertTrue(empty($this->logger->testLog['warning']));

    $this->assertNotNull(BProductImg::model()->findByAttributes(array('parent' => 1, 'name' => 'test_file01.jpg', 'type' => 'main')));
    $this->assertNotNull(BProductImg::model()->findByAttributes(array('parent' => 1, 'name' => 'test_file02.jpg', 'type' => 'gallery')));
    $this->assertNotNull(BProductImg::model()->findByAttributes(array('parent' => 2, 'name' => 'test_file03.jpg', 'type' => 'main')));

    $this->assertTrue(file_exists($this->testOutDir.'/test_file01.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/pre_test_file01.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/big_test_file01.jpg'));

    $this->assertTrue(file_exists($this->testOutDir.'/test_file02.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/pre_test_file02.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/big_test_file02.jpg'));

    $this->assertTrue(file_exists($this->testOutDir.'/test_file03.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/pre_test_file03.jpg'));
    $this->assertTrue(file_exists($this->testOutDir.'/big_test_file03.jpg'));
  }
}