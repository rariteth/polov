<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

use argilla\core\image\imageMaker\command\Fit;
use argilla\core\image\imageMaker\command\Resize;
use PHPUnit\Framework\TestCase;

use argilla\import\image\handler\ProductImageHandler;

class ProductImageHandlerTest extends TestCase
{
  /**
   * @var DaoProduct
   */
  protected $daoProduct;

  /**
   * @var DaoProductImage
   */
  protected $daoProductImage;

  protected $tempDir;

  public function setUp()
  {
    parent::setUp();

    $this->daoProduct = new DaoProduct();

    $this->daoProduct->insertProduct([
      'id' => 1,
      'sync_id' => 'НТ000005529',
      'name' => 'test'
    ]);

    $this->daoProduct->insertProduct([
      'id' => 2,
      'sync_id' => 'НТ000006431',
      'name' => 'test2'
    ]);

    $this->daoProductImage = new DaoProductImage();
    $this->daoProductImage->insertImage([
      'id' => 1,
      'parent' => 2,
      'name' => 'test2.jpg',
      'type' => 'main'
    ]);

    $this->tempDir = __DIR__.'/../resources/tmp';

    mkdir($this->tempDir, 0777);
    chmod($this->tempDir, 0777);
  }

  /**
   * @throws Exception
   */
  public function testProductImageHandlerCreateNew()
  {
    $this->assertFileNotExists($this->tempDir.'/test1.jpg');
    $this->assertFileNotExists($this->tempDir.'/pre_test1.jpg');
    $this->assertFileNotExists($this->tempDir.'/big_test1.jpg');
    $this->assertFileNotExists($this->tempDir.'/fit_test1.jpg');
    $image = $this->daoProductImage->getImageByAttributes(['parent' => 1]);
    $this->assertEmpty($image);

    $bundle = new argilla\core\reader\Bundle();
    $bundle->addItem(['НТ000005529',	'productImage_small,productImage_big', 'test1.jpg',	'TRUE']);

    $handler = new ProductImageHandler();
    $handler->setImageHandlerConfig($this->createConfig());
    $commandList = $handler->createCommandList($bundle);

    $commandManager = new argilla\core\command\DependedCommandManager();
    $commandManager->setCommandList($commandList);
    $commandManager->run();

    $this->assertFileExists($this->tempDir.'/test1.jpg');
    $this->assertFileExists($this->tempDir.'/pre_test1.jpg');
    $this->assertFileExists($this->tempDir.'/big_test1.jpg');
    $this->assertFileExists($this->tempDir.'/fit_test1.jpg');
    $image = $this->daoProductImage->getImageByAttributes(['parent' => 1]);
    $this->assertEquals($image['name'], 'test1.jpg');
    $this->assertEquals($image['type'], 'main');

    $this->assertFileExists($this->tempDir.'/test1.jpg');

    // Проверка дублирования записей в БД
    $commandManager->run();
    $images = $this->daoProductImage->getImagesByAttributes(['parent' => 1]);
    $this->assertEquals(count($images), 1);
  }

  /**
   * @throws Exception
   */
  public function testProductImageHandlerUpdate()
  {
    copy(__DIR__.'/../resources/original/test2.jpg', $this->tempDir.'/test2.jpg');
    copy(__DIR__.'/../resources/original/test2.jpg', $this->tempDir.'/pre_test2.jpg');
    copy(__DIR__.'/../resources/original/test2.jpg', $this->tempDir.'/big_test2.jpg');
    copy(__DIR__.'/../resources/original/test2.jpg', $this->tempDir.'/fit_test2.jpg');

    $this->assertFileExists($this->tempDir.'/test2.jpg');
    $this->assertFileExists($this->tempDir.'/pre_test2.jpg');
    $this->assertFileExists($this->tempDir.'/big_test2.jpg');
    $this->assertFileExists($this->tempDir.'/fit_test2.jpg');
    $this->assertFileNotExists($this->tempDir.'/test2_1.jpg');
    $this->assertFileNotExists($this->tempDir.'/pre_test2_1.jpg');
    $this->assertFileNotExists($this->tempDir.'/big_test2_1.jpg');
    $this->assertFileNotExists($this->tempDir.'/fit_test2_1.jpg');
    $image = $this->daoProductImage->getImageByAttributes(['parent' => 2]);
    $this->assertEquals($image['name'], 'test2.jpg');

    $bundle = new argilla\core\reader\Bundle();
    $bundle->addItem(['НТ000006431',	'productImage_small,productImage_big', 'test2.jpg',	'TRUE']);

    $handler = new ProductImageHandler();
    $handler->setImageHandlerConfig($this->createConfig());
    $commandList = $handler->createCommandList($bundle);

    $commandManager = new argilla\core\command\DependedCommandManager();
    $commandManager->setCommandList($commandList);
    $commandManager->run();

    $this->assertFileExists($this->tempDir.'/test2_1.jpg');
    $this->assertFileExists($this->tempDir.'/pre_test2_1.jpg');
    $this->assertFileExists($this->tempDir.'/big_test2_1.jpg');
    $this->assertFileExists($this->tempDir.'/fit_test2_1.jpg');
    $image = $this->daoProductImage->getImageByAttributes(['parent' => 2]);
    $this->assertEquals($image['id'], '1');
    $this->assertEquals($image['name'], 'test2_1.jpg');
    $this->assertEquals($image['type'], 'main');
  }

  /**
   * @throws Exception
   */
  public function testProductImageHandlerEmptyImage()
  {
    copy(__DIR__.'/../resources/original/test2.jpg', $this->tempDir.'/test2.jpg');
    copy(__DIR__.'/../resources/original/test2.jpg', $this->tempDir.'/pre_test2.jpg');
    copy(__DIR__.'/../resources/original/test2.jpg', $this->tempDir.'/big_test2.jpg');
    copy(__DIR__.'/../resources/original/test2.jpg', $this->tempDir.'/fit_test2.jpg');

    $this->assertFileExists($this->tempDir.'/test2.jpg');
    $this->assertFileExists($this->tempDir.'/pre_test2.jpg');
    $this->assertFileExists($this->tempDir.'/big_test2.jpg');
    $this->assertFileExists($this->tempDir.'/fit_test2.jpg');
    $image = $this->daoProductImage->getImageByAttributes(['parent' => 2]);
    $this->assertEquals($image['name'], 'test2.jpg');

    $bundle = new argilla\core\reader\Bundle();
    $bundle->addItem(['НТ000006431',	'productImage_small,productImage_big', '',	'TRUE']);

    $handler = new ProductImageHandler();
    $handler->setImageHandlerConfig($this->createConfig());
    $commandList = $handler->createCommandList($bundle);

    $commandManager = new argilla\core\command\DependedCommandManager();
    $commandManager->setCommandList($commandList);
    $commandManager->run();

    $this->assertFileExists($this->tempDir.'/test2.jpg');
    $this->assertFileExists($this->tempDir.'/pre_test2.jpg');
    $this->assertFileExists($this->tempDir.'/big_test2.jpg');
    $this->assertFileExists($this->tempDir.'/fit_test2.jpg');
    $image = $this->daoProductImage->getImageByAttributes(['parent' => 2]);
    $this->assertEquals($image['id'], '1');
    $this->assertEquals($image['name'], 'test2.jpg');
    $this->assertEquals($image['type'], 'main');
  }

  /**
   * @throws Exception
   */
  public function testDeleteFilesAndDirectories()
  {
    copy(__DIR__.'/../resources/original/test2.jpg', $this->tempDir.'/test2.jpg');
    mkdir($this->tempDir.'/subdir');
    copy(__DIR__.'/../resources/original/test2.jpg', $this->tempDir.'/subdir/test2.jpg');

    $fileBackup = new \argilla\import\FileBackup();
    $fileBackup->removeFilesAndDirectories($this->tempDir);

    $this->assertEmpty(glob($this->tempDir.'/*'));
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
      'product_img'
    ]);
    $clearTable->clear();

    array_map( function ($file) {
      if(!is_dir($file) )
        unlink($file);
    }, \CFileHelper::findFiles($this->tempDir) );

    array_map( function ($file) {
      if(is_dir($file) )
        rmdir($file);
    }, glob( $this->tempDir.'/*' ));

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

    $imageManager = \argilla\core\image\imageMaker\ImageManagerFactory::createImageManager();

    $copyTemplate = new \argilla\core\image\imageMaker\command\Copy('', '');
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

    $resizeTemplate = new Resize($imageManager);
    $resizeTemplate->setQuality(97);
    $resizeTemplate->setPrefix('big_');
    $resizeTemplate->setWidth(505);
    $resizeTemplate->setHeight(600);
    $config->addTemplateCommand($resizeTemplate);

    return $config;
  }
}