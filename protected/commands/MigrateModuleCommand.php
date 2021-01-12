<?php
class MigrateModuleCommand extends SMigrateCommand
{
  public $defaultAction='up';

  protected $moduleName;

  protected function resolveRequest($args)
  {
    $this->moduleName = Arr::cut($args, 0);

    $args[] = '--migrationPath=frontend.modules.'.$this->moduleName.'.migrations';

    return parent::resolveRequest($args);
  }
}