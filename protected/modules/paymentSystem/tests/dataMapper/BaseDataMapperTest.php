<?php
namespace argilla\modules\paymentSystem\tests\dataMapper;

use PHPUnit\Framework\TestCase;

class BaseDataMapperTest extends TestCase
{
  /**
   * @var \CDbConnection
   */
  protected $dbConnection;

  public function setUp()
  {
    $this->dbConnection = DbConnectionFactory::create();
  }

  public function testDbConnection()
  {
    $this->assertEquals(true, $this->dbConnection->active);
  }
}