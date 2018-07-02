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
  private $dao;

  public function __construct($name = null, array $data = [], $dataName = '')
  {
    parent::__construct($name, $data, $dataName);

    $this->dao = new DaoParameter();
  }

  public function setUp()
  {
    parent::setUp();


    $this->dao->insertParameter([
      'id' => 1,
      'param_id' => '1',
    ]);
  }

  public function testFillParameters()
  {
    $storage = new \argilla\ext\parameterExchange\data\ParameterStorage();

    $storage->fillParameters([1,2,3], []);

    $this->assertTrue(false);
  }

  public function tearDown()
  {
    parent::tearDown();

    $this->dao->deleteParameters([]);
  }
}