<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.TemporaryDbManager');

abstract class AbstractDataReader
{
  /**
   * @var TemporaryDbManager
   */
  protected $dbManager;

  public function __construct()
  {
    $this->dbManager = new TemporaryDbManager();
    $this->init();
  }

  abstract public function init();

  abstract public function finish();
}