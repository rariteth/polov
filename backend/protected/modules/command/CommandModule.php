<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class CommandModule extends BModule
{
  public $defaultController = 'BCommand';

  public $name = 'Отложенные операции';

  public $enabled = false;

  public function init()
  {
    parent::init();
    $this->setImport([
      'command.handlers.*',
    ]);
  }
}