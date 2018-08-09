<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
use PHPUnit\Framework\TestCase;

class ParameterStorageTest extends TestCase
{
  /**
   * @var DaoParameter
   */
  private $dao;

  public function setUp()
  {
    parent::setUp();
    $this->dao = new DaoParameter();
  }

  /**
   * @throws \argilla\import\parameter\exception\ChangeParameterNameTypeException
   */
  public function testParameterHandler()
  {
    $parameter = $this->dao->getParameterByAttributes(['value' => 'Бумага']);
    $this->assertEmpty($parameter);

    $parameterName = $this->dao->getParameterNameByAttributes(['sync_id' => 'basis']);
    $this->assertEmpty($parameterName);


    $merged = new \argilla\import\parameter\dto\MergedDto();
    $merged->basis = 'Бумага';
    $merged->vid = [
      'Бумажные',
      'Тканевые'
    ];
    $merged->oboima_id = 1;

    $oboima = new \argilla\import\parameter\dto\OboimaDto();
    $oboima->oboima_id = '1';
    $oboima->code = '01-camouflage';

    $json = new \argilla\import\parameter\dto\JsonDto();
    $json->merged = $merged;
    $json->oboima = $oboima;

    $bundle = new \argilla\core\reader\Bundle();
    $bundle->addItem($json);

    $parameterHandler = new \argilla\import\parameter\handler\ParameterHandler();
    $commands = $parameterHandler->createCommandList($bundle);

    $commandManager = new \argilla\core\command\CommandManager();
    $commandManager->setCommandList($commands);
    $commandManager->run();

    $parameterName = $this->dao->getParameterNameByAttributes(['sync_id' => 'basis']);
    $this->assertNotEmpty($parameterName);

    $parameter = $this->dao->getParameterByAttributes(['param_id' => $parameterName['id']]);
    $this->assertEquals($parameter['value'], 'Бумага');
  }


  public function tearDown()
  {
    parent::tearDown();

    Yii::import('frontend.extensions.argillaImport.components.writer.ClearTable');
    Yii::import('frontend.extensions.argillaImport.tests.components.DummyConsoleLogger');

    $clearTable = new ClearTable(new DummyConsoleLogger(''));
    $clearTable->clear = true;
    $clearTable->clearTables = array(
      '{{product}}',
      '{{product_param}}',
      '{{product_param_name}}',
      '{{product_param_variant}}',
      '{{product_param_assignment}}'
    );
    $clearTable->clear();
  }
}