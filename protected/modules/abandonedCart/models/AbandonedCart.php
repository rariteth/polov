<?php

namespace argilla\modules\abandonedCart\models;

use SActiveRecord;

/**
 * Class AbandonedCart
 * @property integer $code_id
 * @property string $header
 * @property integer $enabled
 * @property string $text
 * @property string $time_show
 * @property string $time
 */
class AbandonedCart extends SActiveRecord
{
  public function getTimeShowSeconds() :int
  {
    return $this->timeToSec($this->time_show);
  }

  public function getTimeSeconds() :int
  {
    return $this->timeToSec($this->time);
  }

  protected function timeToSec($time)
  {
    $timeArray = explode(':', $time);
    $seconds = $timeArray[0] * 60;
    $seconds += $timeArray[1];

    return intval($seconds);
  }
}