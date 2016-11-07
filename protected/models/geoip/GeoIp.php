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
    $ip = ip2long($ip);
    $index = $this->findIndex($ip);

    if( $record = $this->find('num=:index', array(':index' => $index)) )
      return intval($record->cityId);

    return null;
  }

  private function findIndex($ip)
  {
    $maxIndex = $this->getCountRows();
    $minIndex = 1;
    $num = null;
    while($minIndex < $maxIndex && $num === null)
    {
      $currentIndex = intval(($minIndex + $maxIndex) / 2);
      $record = $this->find('num=:index', array(':index' => $currentIndex));
      $start = $record->start;
      $stop = $record->stop;

      if( $ip >= $start && $ip <= $stop )
        $num = $currentIndex;

      if( $ip < $start )
        $maxIndex = $currentIndex;
      if( $ip > $start )
        $minIndex = $currentIndex + 1;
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