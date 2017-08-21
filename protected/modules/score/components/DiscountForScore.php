<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\score\components;

use argilla\collection\interfaces\InterfaceSumTotalCondition;

class DiscountForScore implements InterfaceSumTotalCondition
{
  /**
   * @var ScoreApi
   */
  private $scoreApi;

  public function __construct(ScoreApi $scoreApi)
  {
    $this->scoreApi = $scoreApi;
  }

  public function correctSum(&$sum)
  {
    $sum = $sum - $this->scoreApi->getSpendScore();
  }
}