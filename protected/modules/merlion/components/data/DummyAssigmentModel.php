<?php
namespace argilla\modules\merlion\components\data;

use BProductStructure;

class DummyAssigmentModel extends BProductStructure
{
  public $partition_id;

  public $section_id;

  public $type_id;

  public function getPrimaryKey()
  {
    return 1;
  }
}