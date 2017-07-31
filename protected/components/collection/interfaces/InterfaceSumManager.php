<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\collection\interfaces;

use argilla\collection\components\FCollection;

interface InterfaceSumManager
{
  public function getItemSum($item);

  public function getSum(FCollection $collection);

  public function getSumTotal(FCollection $collection);

  public function addCorrectSumTotalCondition(InterfaceSumTotalCondition $sumTotalCondition);
}