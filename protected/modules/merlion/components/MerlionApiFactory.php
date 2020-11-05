<?php

namespace argilla\modules\merlion\components;

use argilla\modules\merlion\ConfigTest;

class MerlionApiFactory
{
  static $api;

  public static function create()
  {
    if( !self::$api )
      self::$api = new MerlionApi(new ConfigTest());

    return self::$api;
  }
}