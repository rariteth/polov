<?php

namespace argilla\modules\merlion\components\import;

use argilla\core\traits\Singleton;

class SyncIdConverter
{
  public static function getSyncId($id)
  {
    return 'merlion-'.$id;
  }
}