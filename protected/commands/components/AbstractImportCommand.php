<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Class AbstractImportCommand
 * @mixin CurrentTransactionBehavior
 */
class AbstractImportCommand extends LoggingCommand
{
  public $logFileName = 'import.log';

  public function behaviors()
  {
    return CMap::mergeArray(
      parent::behaviors(),
      array(
        'currentTransactionBehavior' => array('class' => 'frontend.share.behaviors.CurrentTransactionBehavior')
      )
    );
  }
}