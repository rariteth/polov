<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BPromoCodeController extends BController
{
  public $position = 30;

  public $name = 'Промо коды';

  public $modelClass = 'BPromoCode';

  protected function getModelsAllowedForSave()
  {
    return array('periods' => 'BPromoCodePeriod');
  }
}