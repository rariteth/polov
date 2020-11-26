<?php
class MigrateModuleCommand extends CConsoleCommand
{
  public $defaultAction='up';


  public function actionUp($args)
  {
    if( empty($args[0]) )
    {
      echo 'Введите название модуля! Пример: migratemodule up [moduleName]'.PHP_EOL;
      return;
    }

    $this->migrateUp($args[0]);
  }

  protected function migrateUp($moduleName)
  {
    $this->commandRunner->run(['bin/yiic', 'migrate', 'up', '--migrationPath=frontend.modules.'.$moduleName.'.migrations']);
  }
}