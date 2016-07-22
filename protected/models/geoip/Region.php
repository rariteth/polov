<?php
/**
 * User: tatarinov
 * Date: 17.11.12
 * @property string id
 * @property string name
 */
class Region extends FActiveRecord
{
  public function tableName()
  {
    return '{{geoip_region}}';
  }
}
?>