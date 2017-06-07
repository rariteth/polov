<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @property integer $id
 * @property string $email
 * @property string $confimation_key
 * @property integer $active
 */
class BlogSubscriber extends FActiveRecord
{
  public function tableName()
  {
    return '{{blog_subscribers}}';
  }

  public function attributeLabels()
  {
    return [
      'email' => 'E-mail',
      'confirmation_key' => 'Код подтверждения',
    ];
  }

  public function rules()
  {
    return [
      ['email', 'required'],
      ['email', 'email'],
      ['email', 'unique', 'message' => 'Вы уже подписаны на рассылку'],
      ['confimation_key, active', 'safe'],
    ];
  }

  public function subscribe()
  {
    $this->confimation_key = Utils::generatePassword(32);
    $this->active = 0;
    $this->save(false);
  }

  public function activate()
  {
    $this->active = 1;
    $this->save(false);
  }

  public function deactivate()
  {
    $this->active = 0;
    $this->confimation_key = Utils::generatePassword(32);
    $this->save(false);
  }

  public function unsubscribe()
  {
    $this->delete();
  }
}