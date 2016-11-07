<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */

Yii::import('frontend.share.helpers.Arr');

/**
 * Class UpdateGeoipCommand
 */
class UpdateGeoipCommand extends CConsoleCommand
{
  public $databasePath = 'http://ipgeobase.ru/files/db/Main/geo_files.tar.gz';

  public $citiesPath = 'phar:///var/tmp/geo_files.tar.gz/cities.txt';

  public $cidrOptimPath = 'phar:///var/tmp/geo_files.tar.gz/cidr_optim.txt';

  public $tmpFile = '/var/tmp/geo_files.tar.gz';

  public $tmpDatabase = '/var/tmp/sng.sqlite3';

  public $output;

  private $cities = array();

  private $cidrOptim = array();

  private $countries = array();

  /**
   * @var CDbCommandBuilder
   */
  private $builder;

  public function actionIndex($output = '/usr/local/share/geoip/sng.sqlite3')
  {
    $this->output = $output;

    $this->loadDatabase();
    $this->createSqliDatabase();

    $this->buildData();
    rename($this->tmpDatabase, $this->output);
    chmod($this->output, 0664);
  }

  private function loadDatabase()
  {
    if( $result = file_get_contents($this->databasePath) )
    {
      file_put_contents($this->tmpFile, $result);

      $archive = new PharData($this->tmpFile);
      $this->cities = $this->prepareData(file_get_contents($this->citiesPath));
      $this->cidrOptim = $this->prepareData(file_get_contents($this->cidrOptimPath));
    }
  }

  private function buildData()
  {
    $cities = $ips = array();

    $index = 0;
    foreach($this->cidrOptim as $value)
    {
      if( !empty($value[1]) && $value[4] !== '-' )
      {
        $ips[$index] = array('num' => $index, 'start' => $value[0], 'stop' => $value[1], 'country' => $value[3], 'cityId' => $value[4]);
        $this->countries[$value[4]] = $value[3];
        $index++;
      }
    }

    foreach($this->cities as $key => $value)
      if( !empty($value[1]) )
        $cities[$key] = array('id' => $value[0], 'country' => Arr::get($this->countries, $value[0]), 'city' => $value[1], 'oblast' => $value[2], 'okrug' => $value[3], 'x' => $value[4], 'y' => $value[5]);

    $this->insertArray($cities, 'cities');
    $this->insertArray($ips, 'ips');
  }

  private function createSqliDatabase()
  {
    $connection = new CDbConnection('sqlite:'.$this->tmpDatabase);
    $this->builder = $connection->getCommandBuilder();
    $this->builder->createSqlCommand('DROP TABLE IF EXISTS cities')->execute();
    $this->builder->createSqlCommand('DROP TABLE IF EXISTS ips')->execute();
    $this->builder->createSqlCommand('CREATE TABLE cities (id INTEGER PRIMARY KEY, country TEXT, city TEXT, oblast TEXT, okrug TEXT, x REAL, y REAL);')->execute();
    $this->builder->createSqlCommand('CREATE TABLE ips (num INTEGER PRIMARY KEY, start INTEGER, stop INTEGER, country TEXT, cityId INTEGER);')->execute();
  }

  private function insertArray($array, $table, $limit = 100)
  {
    $data = array();

    foreach($array as $key => $value)
    {
      $data[$key] = $value;

      if( count($data) === $limit )
      {
        $this->builder->createMultipleInsertCommand($table, $data)->execute();
        $data = array();
      }
    }

    $this->builder->createMultipleInsertCommand($table, $data)->execute();
  }

  private function prepareData($array)
  {
    $array = iconv('cp1251', 'utf-8', $array);

    return array_map(function($item) {
      return explode("\t", $item);
    }, explode("\n", $array));
  }
}