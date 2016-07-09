<?php
/**
 * @author Nikita Melnikov <melnikov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.banner.controllers
 */
class BActionController extends BController
{
  public $name = 'Акции';

  public $modelClass = 'BAction';

  public $position = 20;

  protected function getModelsAllowedForSave()
  {
    return array('periods' => 'BActionPeriod');
  }
}