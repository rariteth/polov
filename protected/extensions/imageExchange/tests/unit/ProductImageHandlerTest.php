<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

use argilla\ext\catalogExchange\writer\ActionManager;
use argilla\ext\catalogExchange\writer\actionScope\ActionScope;
use argilla\ext\imageExchange\action\FileAction;
use argilla\ext\imageExchange\action\ImageWriterAction;
use PHPUnit\Framework\TestCase;

use argilla\ext\imageExchange\handler\ProductImageHandler;
use argilla\ext\imageExchange\imageMaker\InterventionImageMaker;
use argilla\ext\imageExchange\imageMaker\ImageMakerRule;
use argilla\catalog\dto\ProductImage;
use argilla\ext\imageExchange\imageMaker\actions\Resize;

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
  }

  /**
   * @throws Exception
   */
  public function testHandleBundle()
  {
    $actions = $this->createActions();

    $this->assertEquals($actions[0]->getActionClass(), FileAction::class);
    $this->assertEquals($actions[0]->getActionType(), ActionScope::TYPE_INSERT);
    /** @var ImageMakerRule $maker */
    $maker = $actions[0]->getItems()[0];

    $this->assertEquals(realpath(__DIR__.'/../resources/original/test1.jpg'), $maker->getImageFile());
    $this->assertInstanceOf(Resize::class, $maker->getActions()[0]);

    $this->assertEquals($actions[1]->getActionClass(), ImageWriterAction::class);
    $this->assertEquals($actions[1]->getActionType(), ActionScope::TYPE_INSERT);

    /** @var ProductImage $productImage */
    $productImage = $actions[1]->getItems()[0];
    $this->assertEquals($productImage->id, null);
    $this->assertEquals($productImage->name, 'test1.jpg');
    $this->assertEquals($productImage->parent, 1);
    $this->assertEquals($productImage->type, 'main');

    $this->assertFileExists($this->tempDir.'/');
  }


  /**
   * @throws Exception
   */
  public function testResize()
  {
    $actions = $this->createActions();

    /** @var ImageMakerRule $maker */
    $maker = $actions[0]->getItems()[0];

    $actionManger = new ActionManager();
    $actionManger->executeActions($actions);

    //\Intervention\Image\Facades\Image::

    //$this->
  }

  public function tearDown()
  {
    parent::tearDown();

    $this->daoProduct->deleteProductsByAttributes(['id' => [1, 2]]);
    $this->daoProductImage->deleteByAttributes(['parent' => [1, 2]]);

    rmdir($this->tempDir);

    //$dao = new DaoCommon('{{product_collection}}');
    //$dao->delete([]);
  }

  /**
   * @return \argilla\ext\catalogExchange\writer\actionScope\IActionScope[]
   * @throws Exception
   */
  protected function createActions()
  {
    $bundle = new argilla\ext\reader\Bundle();
    $bundle->addItem(['НТ000005529',	'productImage_small,productImage_big', 'test1.jpg',	'TRUE']);
    $bundle->addItem(['НТ000006431',	'productImage_small,productImage_big', 'test2.jpg',	'TRUE']);

    $config = new \argilla\ext\imageExchange\handler\ImageHandlerConfig();
    $config->setSrcImagePath(__DIR__.'/../resources/original/');
    $config->setOutImagePath(__DIR__.'/../resources/tmp');
    $config->setImageMaker(new InterventionImageMaker());

    $imageMakerRule = new ImageMakerRule();
    $imageMakerRule->setQuality(95);
    $imageMakerRule->setPrefix('pre');
    $imageMakerRule->resize(100, 300);

    $config->addImageMakerRules($imageMakerRule);

    $handler = new ProductImageHandler();
    $handler->setImageHandlerConfig($config);
    $actions = $handler->handleBundle($bundle);

    return $actions;
  }
}