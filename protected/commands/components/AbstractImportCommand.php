<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.CurrentTransaction');
/**
 * Class AbstractImportCommand
 */
class AbstractImportCommand extends LoggingCommand
{
  public $logFileName = 'import.log';

  /**
   * @var CurrentTransaction
   */
  protected $transaction;

  public function init()
  {
    $this->transaction = new CurrentTransaction();
    parent::init();
  }
}