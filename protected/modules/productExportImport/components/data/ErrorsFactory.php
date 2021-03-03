<?php

namespace argilla\modules\productExportImport\components\data;


use argilla\core\traits\Singleton;

/**
 * Class ErrorsFactory
 * @method static self getInstance()
 */
class ErrorsFactory
{
  use Singleton;

  /**
   * @param $row
   * @param $column
   *
   * @return Error
   */
  public function disallowCreatNew()
  {
    return new Error('Создание новых записей запрещено, создание новую запись через backend');
  }
}