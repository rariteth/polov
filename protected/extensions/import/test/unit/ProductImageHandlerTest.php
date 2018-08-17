<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

use PHPUnit\Framework\TestCase;

use argilla\import\image\handler\ProductImageHandler;
use argilla\import\image\imageMaker\InterventionImageMaker;
use argilla\import\image\imageMaker\ImageMakerRule;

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
      'name' => 'test_current1.jpg',
      'type' => 'main'
    ]);

    $this->tempDir = __DIR__.'/../resources/tmp';

    mkdir($this->tempDir, 0777);
    chmod($this->tempDir, 0777);
  }

  /**
   * @throws Exception
   */
  public function testProductImageHandler()
  {
    $this->assertFileNotExists($this->tempDir.'/test1.jpg');
    $image = $this->daoProductImage->getImageByAttributes(['parent' => 1]);
    $this->assertEmpty($image);

    $commands = $this->createCommandList();

    $commandManager = new argilla\core\command\DependedCommandManager();
    $commandManager->setCommandList($commands);
    $commandManager->run();

    $this->assertFileExists($this->tempDir.'/pre_test1.jpg');
    $image = $this->daoProductImage->getImageByAttributes(['parent' => 1]);
    $this->assertEquals($image['name'], 'test1.jpg');
    $this->assertEquals($image['type'], 'main');
  }

  public function tearDown()
  {
    parent::tearDown();


    $clearTable = new \argilla\core\db\ClearTable();
    $clearTable->setTablesList([
      'product',
      'product_img'
    ]);
    $clearTable->clear();

    array_map( "unlink", glob( $this->tempDir.'/*' ) );
    rmdir($this->tempDir);

    //$dao = new DaoCommon('{{product_collection}}');
    //$dao->delete([]);
  }

  /**
   * @throws Exception
   */
  protected function createCommandList()
  {
    $bundle = new argilla\core\reader\Bundle();
    $bundle->addItem(['НТ000005529',	'productImage_small,productImage_big', 'test1.jpg',	'TRUE']);
    $bundle->addItem(['НТ000006431',	'productImage_small,productImage_big', 'test2.jpg',	'TRUE']);

    $config = new \argilla\import\image\handler\ImageHandlerConfig();
    $config->setSrcImagePath(__DIR__.'/../resources/original/');
    $config->setOutImagePath(__DIR__.'/../resources/tmp');
    $config->setImageMaker(new InterventionImageMaker());

    $imageMakerRule = new ImageMakerRule();
    $imageMakerRule->setQuality(95);
    $imageMakerRule->setPrefix('pre_');
    $imageMakerRule->resize(100, 300);
    $config->addImageMakerRules($imageMakerRule);

    $imageMakerRule = new ImageMakerRule();
    $imageMakerRule->setQuality(95);
    $imageMakerRule->setPrefix('prefit_');
    $imageMakerRule->fit(100, 300);
    $config->addImageMakerRules($imageMakerRule);

    $imageMakerRule = new ImageMakerRule();
    $imageMakerRule->setQuality(95);
    $imageMakerRule->setPrefix('big_');
    $imageMakerRule->resize(500, 500);
    $config->addImageMakerRules($imageMakerRule);
/*
    $imageMakerRule = new ImageMakerRule();
    $imageMakerRule->resize(null, null);
    $config->addImageMakerRules($imageMakerRule);*/

    $handler = new ProductImageHandler();
    $handler->setImageHandlerConfig($config);
    $commandList = $handler->createCommandList($bundle);

    return $commandList;
  }
}