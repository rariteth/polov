<?php
/**
 * @author Alexey Tatarivov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2013 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BCatalogImportLogController extends BBaseLogViewController
{
  public $enabled = true;

  public $position = 40;

  public $name = 'Импорт каталога';

  public $logFileName = 'import.log';

  public $showBy = 300;
}