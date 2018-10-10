<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class TwoWayAssociationTest extends \PHPUnit\Framework\TestCase
{
  /**
   * @var DaoProduct
   */
  protected $daoProduct;

  /**
   * @var DaoCommon
   */
  protected $dao;

  public function setUp()
  {
    parent::setUp();

    $this->daoProduct = new DaoProduct();
    $this->daoProduct->insertProduct([
      'id' => 1,
      'name' => 'test 1'
    ]);
    $this->daoProduct->insertProduct([
      'id' => 2,
      'name' => 'test 2'
    ]);
    $this->daoProduct->insertProduct([
      'id' => 3,
      'name' => 'test 3'
    ]);
    $this->daoProduct->insertProduct([
      'id' => 4,
      'name' => 'test 4'
    ]);
    $this->daoProduct->insertProduct([
      'id' => 5,
      'name' => 'test 5'
    ]);
    $this->daoProduct->insertProduct([
      'id' => 6,
      'name' => 'test 6'
    ]);

    $this->dao = new DaoCommon('{{product_common_association}}');
  }

  public function testAssociation()
  {
    $this->assertEmpty($this->dao->getAll(['association_group' => 'color']));
    $this->assertEmpty($this->dao->getAll(['association_group' => 'companion']));

    $merged = new \argilla\import\parameter\dto\MergedDto();
    $merged->oboima_id = 1;
    $merged->other_color = [1, 2, 3];
    $merged->companion = [4, 5, 6, 1000, 1001];

    $oboima = new \argilla\import\parameter\dto\OboimaDto();
    $oboima->oboima_id = '1';
    $oboima->code = '01-camouflage';

    $json = new \argilla\import\parameter\dto\JsonDto();
    $json->merged = $merged;
    $json->oboima = $oboima;

    $bundle = new \argilla\core\reader\Bundle();
    $bundle->addItem($json);

    $handler = new \argilla\import\twoWayAssociation\handler\TwoWayAssociationHandler();

    $commandList = $handler->createCommandList($bundle);
    $commandManager = new \argilla\core\command\CommandManager();
    $commandManager->setCommandList($commandList);
    $commandManager->run();

    $this->assertCount(3, $this->dao->getAll(['association_group' => 'color']));
//    $this->assertCount(4, $this->dao->getAll(['association_group' => 'companion']));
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
      'product_common_association'
    ]);
    $clearTable->clear();
  }
}