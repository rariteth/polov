<?php
/**
 * @author Alexey Tatarivov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2013 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BRemainderImportLogController extends BBaseLogViewController
{
  public $enabled = true;

  public $position = 30;

  public $name = 'Импорт цены и остатков';

  public $logFileName = 'price_and_remainder_import.log';

  public $showBy = 300;
}