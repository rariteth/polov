<?php
namespace argilla\modules\remainder\models;

use argilla\core\db\dbConnectionBridge\YiiDbConnection;
use argilla\modules\paymentSystem\entity\Merchant;
use argilla\modules\paymentSystem\repository\MerchantRepository;
use argilla\modules\remainder\RemainderConfig;
use Yii, SActiveRecord;
Yii::import('share.components.SActiveRecord');

/**
 * Class Warehouse
 * @method static self model(string $class = __CLASS__)
 * @method self isPickpoint()
 *
 * @property $sync_id
 * @property $show_for_user
 * @property $name
 * @property $name_site
 * @property $time_work
 * @property $delivery_days
 * @property $phones
 * @property $address
 * @property $coordinates
 * @property $city_id
 * @property integer $merchant_id
 * @property string $email
 * @property string $contact_person
 */
class Warehouse extends SActiveRecord implements \JsonSerializable
{
  public function getDbConnection()
  {
    return RemainderConfig::getInstance()->getDbConnection();
  }

  public function defaultScope()
  {
    return [
     // 'condition' => 'merchant_id > 0'
    ];
  }

  public function scopes()
  {
    return [
      'isPickpoint' => [
        'condition' => 'show_for_user = 1'
      ]
    ];
  }

  public function getId()
  {
    return $this->sync_id;
  }

  public function jsonSerialize()
  {
    return [
      'id' => $this->sync_id,
      'name' => $this->name_site,
      'timeWork' => $this->time_work,
      'deliveryDays' => $this->delivery_days,
      'phones' => $this->phones,
      'address' => $this->address,
      'coordinates' => $this->coordinates,
      'cityId' => $this->city_id
    ];
  }

  public function getMerchant(): Merchant
  {
    $merchantRepository = new MerchantRepository(new YiiDbConnection($this->getDbConnection()));
    return $merchantRepository->getById($this->merchant_id);
  }
}