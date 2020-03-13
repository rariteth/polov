<?php

Yii::import('frontend.share.components.SActiveRecord');

/**
 * Class Settings
 * @method static Settings model(string $class = __CLASS__)
 * @property integer $id
 * @property string $param
 * @property string $value
 * @property string $notice
 */
class Settings extends SActiveRecord
{
  public function getValueToParam($param = null): Settings
  {
    if( !$param )
      return $this;
    
    return $this->findByAttributes(['param' => $param]);
  }
  
}