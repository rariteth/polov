<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.eurowine.EurowineDbConnection');
Yii::import('frontend.extensions.eurowine.EurowineDbConnectionPlug');
Yii::import('frontend.extensions.eurowine.EurowineDbConntctionInterface');

class EurowineApi
{
  /**
   * @var EurowineDbConntctionInterface
   */
  private $dataSource;

  public function __construct()
  {
    //$this->dataSource = new EurowineDbConnectionPlug();
    $this->dataSource = new EurowineDbConnection();
  }

  public function getWarehouses()
  {
    return $this->dataSource->getWarehouses();
  }

  public function getPrices($uidList = null)
  {
    return $this->dataSource->getPrices($uidList);
  }

  public function getRemainders($uidList = null)
  {
    return $this->dataSource->getRemainders($uidList);
  }
}