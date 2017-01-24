<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class OfferParameterUpdater extends ParameterUpdater
{
  protected $parentIdField = 'offer_id';

  protected function init()
  {
    $this->dao = new DaoOfferParameter();
  }
}