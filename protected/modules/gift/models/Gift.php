<?php

namespace argilla\modules\gift\models;


class Gift extends \Product
{
  public function tableName()
  {
    return '{{product}}';
  }
}