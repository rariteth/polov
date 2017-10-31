<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\set;

use CConsoleCommand;

class RefreshSetInfoCommand extends CConsoleCommand
{
  public function actionIndex()
  {
    $setManager = new SetManager();
    $setManager->refreshAll();
  }
}