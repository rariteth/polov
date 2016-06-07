<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class OfferParameterWriter extends ParameterWriter
{
  protected $parentIdField = 'offer_id';

  protected function init()
  {
    $this->dao = new DaoOfferParametersBehavior();
    $this->dao->init();
  }
}