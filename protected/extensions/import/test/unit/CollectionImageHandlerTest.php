<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

use argilla\import\collectionImage\handler\CollectionImageHandler;
use argilla\import\image\imageMaker\command\Fit;
use argilla\import\image\imageMaker\command\Resize;
use PHPUnit\Framework\TestCase;

class CollectionImageHandlerTest extends TestCase
{
  /**
   * @var DaoAssignment
   */
  protected $dao;

  protected $tempDir;

  public function setUp()
  {
    parent::setUp();

    $this->dao = new DaoAssignment();
    $this->dao->insertStructureElement(DaoAssignment::PRODUCT_COLLECTION_TABLE, [
      'id' => 1,
      'sync_id' => 'Бельгия/ARTE/Bohemian',
      'name' => 'test',
      'visible' => 1
    ]);

    $this->dao->insertStructureElement(DaoAssignment::PRODUCT_COLLECTION_TABLE, [
      'id' => 2,
      'sync_id' => 'США/Atlas Wallcoverings',
      'name' => 'test2',
      'img' => 'test2.jpg',
      'visible' => 1
    ]);

    $this->tempDir = __DIR__.'/../resources/tmp';

    mkdir($this->tempDir, 0777);
    chmod($this->tempDir, 0777);
  }

  /**
   * @throws Exception
   */
  public function testCreateNewImage()
  {
    $this->assertFileNotExists($this->tempDir.'/test1.jpg');
    $this->assertFileNotExists($this->tempDir.'/pre_test1.jpg');
    $this->assertFileNotExists($this->tempDir.'/fit_test1.jpg');
    $collection = $this->dao->getStructureElement(DaoAssignment::PRODUCT_COLLECTION_TABLE, ['sync_id' => 'Бельгия/ARTE/Bohemian']);
    $this->assertNotEmpty($collection);
    $this->assertEmpty($collection['img']);

    $bundle = new argilla\core\reader\Bundle();
    $bundle->addItem(['Бельгия/ARTE/Bohemian', 'collectionImage', 'test1.jpg',	'TRUE']);

    $handler = new CollectionImageHandler();
    $handler->setImageHandlerConfig($this->createConfig());
    $commandList = $handler->createCommandList($bundle);

    $commandManager = new argilla\core\command\DependedCommandManager();
    $commandManager->setCommandList($commandList);
    $commandManager->run();

    $this->assertFileExists($this->tempDir.'/test1.jpg');
    $this->assertFileExists($this->tempDir.'/pre_test1.jpg');
    $this->assertFileExists($this->tempDir.'/fit_test1.jpg');
    $collection = $this->dao->getStructureElement(DaoAssignment::PRODUCT_COLLECTION_TABLE, ['sync_id' => 'Бельгия/ARTE/Bohemian']);
    $this->assertEquals($collection['img'], 'test1.jpg');
  }

  /**
   * @throws Exception
   */
  public function testProductImageHandlerUpdate()
  {
    copy(__DIR__.'/../resources/original/test2.jpg', $this->tempDir.'/test2.jpg');
    copy(__DIR__.'/../resources/original/test2.jpg', $this->tempDir.'/pre_test2.jpg');
    copy(__DIR__.'/../resources/original/test2.jpg', $this->tempDir.'/fit_test2.jpg');

    $this->assertFileExists($this->tempDir.'/test2.jpg');
    $this->assertFileExists($this->tempDir.'/pre_test2.jpg');
    $this->assertFileExists($this->tempDir.'/fit_test2.jpg');
    $this->assertFileNotExists($this->tempDir.'/test2_1.jpg');
    $this->assertFileNotExists($this->tempDir.'/pre_test2_1.jpg');
    $this->assertFileNotExists($this->tempDir.'/fit_test2_1.jpg');
    $collection = $this->dao->getStructureElement(DaoAssignment::PRODUCT_COLLECTION_TABLE, ['sync_id' => 'США/Atlas Wallcoverings']);
    $this->assertEquals($collection['name'], 'test2');
    $this->assertEquals($collection['img'], 'test2.jpg');

    $bundle = new argilla\core\reader\Bundle();
    $bundle->addItem(['США/Atlas Wallcoverings', 'collectionImage', 'test2.jpg',	'TRUE']);

    $handler = new CollectionImageHandler();
    $handler->setImageHandlerConfig($this->createConfig());
    $commandList = $handler->createCommandList($bundle);

    $commandManager = new argilla\core\command\DependedCommandManager();
    $commandManager->setCommandList($commandList);
    $commandManager->run();

    $this->assertFileExists($this->tempDir.'/test2_1.jpg');
    $this->assertFileExists($this->tempDir.'/pre_test2_1.jpg');
    $this->assertFileExists($this->tempDir.'/fit_test2_1.jpg');
    $this->assertFileNotExists($this->tempDir.'/test2.jpg');
    $this->assertFileNotExists($this->tempDir.'/pre_test2.jpg');
    $this->assertFileNotExists($this->tempDir.'/fit_test2.jpg');
    $collection = $this->dao->getStructureElement(DaoAssignment::PRODUCT_COLLECTION_TABLE, ['sync_id' => 'США/Atlas Wallcoverings']);
    $this->assertEquals($collection['name'], 'test2');
    $this->assertEquals($collection['img'], 'test2_1.jpg');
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
      DaoAssignment::PRODUCT_COLLECTION_TABLE
    ]);
    $clearTable->clear();

    array_map( "unlink", glob( $this->tempDir.'/*' ) );
    rmdir($this->tempDir);
  }

  /**
   * @return \argilla\import\image\handler\ImageHandlerConfig
   */
  protected function createConfig()
  {
    $config = new \argilla\import\image\handler\ImageHandlerConfig();
    $config->setSrcImagePath(__DIR__.'/../resources/original/');
    $config->setOutImagePath(__DIR__.'/../resources/tmp');

    $imageManager = \argilla\import\image\imageMaker\ImageManagerFactory::createImageManager();

    $copyTemplate = new \argilla\import\image\imageMaker\command\Copy('', '');
    $config->addTemplateCommand($copyTemplate);

    $resizeTemplate = new Resize($imageManager);
    $resizeTemplate->setQuality(97);
    $resizeTemplate->setPrefix('pre_');
    $resizeTemplate->setWidth(294);
    $resizeTemplate->setHeight(365);
    $config->addTemplateCommand($resizeTemplate);

    $resizeTemplate = new Fit($imageManager);
    $resizeTemplate->setQuality(97);
    $resizeTemplate->setPrefix('fit_');
    $resizeTemplate->setWidth(294);
    $resizeTemplate->setHeight(365);
    $config->addTemplateCommand($resizeTemplate);

    return $config;
  }
}