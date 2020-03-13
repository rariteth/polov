<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class FormSessionStore
{
  protected $formName;

  public function __construct($formName)
  {
    $this->formName = $formName;
  }

  public function loadModelData(CModel $model)
  {
    if( $sessionParams = $this->getDataByModel($model) )
    {
      $this->fixArrayParams($sessionParams);
      $model->setAttributes($sessionParams);
    }
  }

  public function saveModelData(CModel $model)
  {
    // todo: сделать проверку на password и не сохранять его
    if( Yii::app()->request->isPostRequest )
    {
      $sessionParams = Yii::app()->request->getPost(get_class($model), []);
      $sessionKey = $this->getSessionKey($model);

      if( !isset(Yii::app()->session[$sessionKey]) )
        Yii::app()->session[$sessionKey] = [];

      $sessionParams = Arr::mergeAssoc(Yii::app()->session[$sessionKey], $sessionParams);
      Yii::app()->session[$sessionKey] = $sessionParams;
    }
  }

  /**
   * @param CModel[] $models
   */
  public function clearSession($models)
  {
    foreach($models as $model)
      unset(Yii::app()->session[$this->getSessionKey($model)]);
  }

  public function clearField($model, $field)
  {
    $key = $this->getSessionKey($model);
    $data = Yii::app()->session[$key];
    unset($data[$field]);
    Yii::app()->session[$key] = $data;

  }

  public function getDataByModel(CModel $model)
  {
    $sessionKey = $this->getSessionKey($model);
    $sessionParams = Yii::app()->session[$sessionKey];

    return $sessionParams;
  }

  protected function fixArrayParams(&$sessionParams)
  {
    // преобразуем значения массивов в строку
    foreach($sessionParams as $key => $value)
    {
      if( is_array($value) )
      {
        $sessionParams[$key] = key($value);
      }
    }
  }

  /**
   * @param CModel $model
   *
   * @return string
   */
  private function getSessionKey(CModel $model)
  {
    return 'form_'.$this->formName.get_class($model);
  }
}