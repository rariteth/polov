<?php

namespace argilla\modules\gift\models;

class BGift extends \BProduct
{
  public function tableName()
  {
    return '{{product}}';
  }

  public function getFrontendModelName()
  {
    return parent::getFrontendModelName();
  }
}