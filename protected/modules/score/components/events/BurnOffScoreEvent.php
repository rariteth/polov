<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\score\components\events;

use argilla\modules\score\components\DaoScore;
use Yii;


class BurnOffScoreEvent extends AbstractScoreEvent
{
  public function getEventId()
  {
    return DaoScore::BURNT_SCORE;
  }

  public function getOrderId()
  {
    return null;
  }

  public function getScore()
  {
    return $this->getScoreApi()->getBalance() * -1;
  }
}