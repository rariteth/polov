<?php

namespace argilla\modules\subscribe\models;

/**
 * Class Subscribe
 * @property int $id
 * @property string $email
 * @property int $confirmed
 * @property int $unsubscribed
 * @method Subscribe static model($className = __CLASS__)
 */
class Subscribe extends \SActiveRecord
{
  public function rules()
  {
    return [
      ['email', 'required'],
      ['email', 'email']
    ];
  }
}