<?php

namespace argilla\share\behaviors;

use CDateValidator;
use CSafeValidator;

/**
 * Class DateTimeBehavior
 * @property $fDate
 * @property $fTime
 */
class DateTimeBehavior extends \SActiveRecordBehavior
{
  public $dateTimeAttribute;

  public $dateFormat = 'd.m.Y';

  public $dateValidateFormat = 'mm.dd.yyyy';

  public $timeFormat = 'H:i';

  //public $timeValidateFormat = 'hh:mm:ss';

  /** @var \DateTime */
  public $fDataTime;

  protected $fTime;

  protected $fDate;

  public function init()
  {
    $validator = new CSafeValidator();
    $validator->attributes = ['fTime', 'fDate'];
    $this->owner->validatorList->add($validator);
    $this->fDataTime = new \DateTime();

    $dateValidator = new CDateValidator();
    $dateValidator->attributes = ['fDate'];
    $dateValidator->format = $this->dateValidateFormat;
    $dateValidator->allowEmpty = false;
    $this->owner->validatorList->add($dateValidator);

/*    $timeValidator = new CDateValidator();
    $timeValidator->attributes = ['fTime'];
    $timeValidator->format = $this->timeFormat;
    $this->owner->validatorList->add($timeValidator);*/
  }

  public function afterFind($event)
  {
    $model = $event->sender;

    if( $model->{$this->dateTimeAttribute} != "0000-00-00 00:00:00" )
      $this->fDataTime = \DateTime::createFromFormat('Y-m-d H:i:s', $model->{$this->dateTimeAttribute});

    $this->setFDate($this->fDataTime->format($this->dateFormat));
    $this->setFTime($this->fDataTime->format($this->timeFormat));
  }

  public function beforeSave($event)
  {
    $model = $event->sender;

    $this->fDataTime = \DateTime::createFromFormat($this->dateFormat.' '.$this->timeFormat, $this->getFDate().' '.$this->getFTime());
    $model->{$this->dateTimeAttribute} = $this->fDataTime->format('Y-m-d H:i:s');
  }

  public function setFDate($value)
  {
    $this->fDate = $value;
  }

  public function setFTime($value)
  {
    $this->fTime = $value;
  }

  public function getFDate()
  {
    return $this->fDate;
  }

  public function getFTime()
  {
    return $this->fTime;
  }
}