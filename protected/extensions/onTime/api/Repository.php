<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\onTime\api;


use Yii, CurrentTransaction, DaoCommon;

Yii::import('frontend.share.components.CurrentTransaction');
Yii::import('frontend.share.components.dao.DaoCommon');

class Repository
{
  /**
   * @var DaoCommon
   */
  private $daoCities;

  /**
   * @var DaoCommon
   */
  private $daoPickPoint;

  /**
   * @var CurrentTransaction
   */
  private $transaction;

  public function __construct()
  {
    $this->daoCities = new DaoCommon('{{ontime_city}}');
    $this->daoPickPoint = new DaoCommon('{{ontime_pickpoint}}');
    $this->transaction = new CurrentTransaction();
  }

  /**
   * @param \stdClass $cityList
   *
   * @throws \Exception
   */
  public function updateCityList($cityList)
  {
    $this->transaction->beginTransaction();
    try
    {
      $this->daoCities->delete([]);
      $inserter = $this->daoCities->createInsertor(1000, \ManyRecordInserter::REPLACE_INTO_MODE);

      foreach($cityList->GetAllCitiesResult->AllCities as $city)
      {
        // Костыль исправляет баг onTime по Москве
        if( $city->CityCode == 1 )
          $city->CityCode = 44;

        $inserter->addAttributes([
          'city_code' => $city->CityCode,
          'delivery_type_id' => $city->DelivetyType_id,
          'fias_code' => $city->AOGUID,
          'city_name' => $city->CityName,
        ]);

        $inserter->save();
      }

      $inserter->save(true);
    }
    catch(\Exception $e)
    {
      $this->transaction->rollbackTransaction();
      throw $e;
    }

    $this->transaction->commitTransaction();
  }

  /**
   * @param \stdClass $pickPointList
   *
   * @throws \Exception
   */
  public function updatePickPointList($pickPointList)
  {
    $this->transaction->beginTransaction();
    try
    {
      $this->daoPickPoint->delete([]);
      $inserter = $this->daoPickPoint->createInsertor(1000, \ManyRecordInserter::REPLACE_INTO_MODE);

      foreach($pickPointList->CDEK_GetPVZResult->PVZ as $pickPoint)
      {
        $inserter->addAttributes([
          'code' => $pickPoint->Code,
          'name' => $pickPoint->Name,
          'city_code' => $pickPoint->CityCode,
          'city' => $pickPoint->City,
          'work_time' => $pickPoint->WorkTime,
          'address' => $pickPoint->Address,
          'phone' => $pickPoint->Phone,
          'coord_x' => $pickPoint->CoordX,
          'coord_y' => $pickPoint->CoordY
        ]);

        $inserter->save();
      }

      $inserter->save(true);
    }
    catch(\Exception $e)
    {
      $this->transaction->rollbackTransaction();
      throw $e;
    }

    $this->transaction->commitTransaction();
  }

  public function getCityByFias($fias)
  {
    return $this->daoCities->getOne(['fias_code' => $fias]);
  }

  public function getAllPickPointByCityCode($cityCode)
  {
    return $this->daoPickPoint->getAll(['city_code' => $cityCode]);
  }
}