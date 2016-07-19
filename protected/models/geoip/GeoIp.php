<?php
/**
 * User: tatarinov
 * Date: 17.11.12
 * @property int num
 * @property int start
 * @property int stop
 * @property int cityId
 */
class GeoIp extends FActiveRecord
{
  public function getDbConnection()
  {
    return Yii::app()->dbGeoIp;
  }

  public function tableName()
  {
    return 'ips';
  }

  public function findCityIndexByIp($ip)
  {
    $ip     = ip2long($ip);
    $index  = $this->findIndex($ip);
    $record = $this->find('num=:index', array(':index' => $index));

    return intval($record->cityId);
  }

  private function findIndex($ip)
  {
    $max_index = $this->getCountRows();
    $min_index = 1;
    $num       = 0;
    while($min_index < $max_index && !$num)
    {
      $cur_index = intval(($min_index + $max_index) / 2);
      $record    = $this->find('num=:index', array(':index' => $cur_index));
      $start     = $record->start;
      $stop      = $record->stop;

      if( $ip >= $start && $ip <= $stop )
        $num = $cur_index;

      if( $ip < $start ) $max_index = $cur_index;
      if( $ip > $start ) $min_index = $cur_index + 1;
    }

    return $num;
  }

  private function getCountRows()
  {
    $sql = "SELECT COUNT(start) AS count FROM ".$this->tableName();

    $connection = $this->getDbConnection();
    $dataReader = $connection->createCommand($sql)->query();
    $result = $dataReader->read();

    return isset($result['count']) ? $result['count'] : 0;
  }
}
?>