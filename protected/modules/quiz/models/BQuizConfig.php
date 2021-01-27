<?php

namespace argilla\modules\quiz\models;

use argilla\core\property\PropertyJsonTrait;
use argilla\core\property\PropertyTrait;
use argilla\modules\quiz\QuizService;
use CFormModel;

class BQuizConfig extends CFormModel
{
  use \BackendActiveRecordTrait;
  use PropertyJsonTrait;
  use PropertyTrait;

  public $config = '{}';

  public $isNewRecord = false;

  /** @var QuizService */
  protected $quizService;

  public function init()
  {
    $this->quizService = new QuizService();
  }

  public function rules()
  {
    return [
      ['config', 'jsonValidate']
    ];
  }

  public function attributeLabels()
  {
    return ['config' => 'Конфигурайия'];
  }

  public function afterConstruct()
  {
    try
    {
      $this->config = $this->quizService->readConfig();
    }
    catch(\Throwable $exception)
    {

    }
  }

  public function jsonValidate()
  {
    try
    {
      $json = json_decode($this->config, true);
    }
    catch(\Throwable $throwable)
    {
      $this->setError();
    }

    if( $json===null || $json===false)
      $this->setError();
  }

  public function saveData()
  {
    $this->quizService->saveConfig($this->config);
  }

  protected function setError()
  {
    $this->addError('config', 'Конфиг не прошел валидацию!');
  }
}