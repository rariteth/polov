<?php

use argilla\modules\remainder\RemainderConfig;

Yii::import('share.components.SActiveRecord');

/**
 * @method static Merchant model(string $class = __CLASS__)
 *
 * @property string $id
 * @property string $name
 * @property string $description
 * @property string $code
 * @property string $shop_id
 * @property string $api_key
 */
class Merchant extends SActiveRecord
{
  const ENCRYPT_KEY = 'Nlrk*Ih0wvri22LqxSd4V6q&';

  public $decryptedApiKey;

  public function getDbConnection()
  {
    return RemainderConfig::getInstance()->getDbConnection();
  }

  public function rules()
  {
    return array(
      array('name, code, shop_id, decryptedApiKey', 'required'),
      array('name, code, shop_id, api_key, decryptedApiKey', 'length', 'max' => 255),
      array('description', 'safe'),
    );
  }

  protected function afterValidate()
  {
    parent::afterValidate();
    $this->api_key = Utils::encrypt($this->decryptedApiKey, self::ENCRYPT_KEY);
  }

  public function afterFind()
  {
    $this->decryptedApiKey = Utils::decrypt($this->api_key, self::ENCRYPT_KEY);
    parent::afterFind();
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'name' => 'Название',
      'description' => 'Описание',
      'code' => 'Код',
      'shop_id' => 'ID в системе оплаты',
      'decryptedApiKey' => 'API ключ',
      'api_key' => 'API ключ',
    ));
  }
}