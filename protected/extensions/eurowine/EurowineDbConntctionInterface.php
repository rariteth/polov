<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
interface EurowineDbConntctionInterface
{
  public function getWarehouses();

  public function getPrices($uidList = null);

  public function getRemainders($uidList = null);

  public function getProviders($uidList = null);

  public function getAssortment($uidList = null);
}