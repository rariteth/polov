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

  public $fTime;

  public $fDate;

  public function init()
  {
    $validator = new CSafeValidator();
    $validator->attributes = ['fTime', 'fDate'];
    $this->owner->validatorList->add($validator);

    $dateRequiredValidator = new \CRequiredValidator();
    $dateRequiredValidator->attributes = ['fDate'];
    $this->owner->validatorList->add($dateRequiredValidator);

    $dateValidator = new CDateValidator();
    $dateValidator->attributes = ['fDate'];
    $dateValidator->format = $this->dateValidateFormat;
    $dateValidator->allowEmpty = false;
    $this->owner->validatorList->add($dateValidator);

/*    $timeValidator = new CDateValidator();
    $timeValidator->attributes = ['fTime'];
    $timeValidator->format = $this->timeFormat;
    $this->owner->validatorList->add($timeValidator);*/

    $this->fDataTime = new \DateTime();
    $this->fDate = $this->fDataTime->format($this->dateFormat);
    $this->fTime = $this->fDataTime->format($this->timeFormat);
  }

  public function afterFind($event)
  {
    $model = $event->sender;

    if( $model->{$this->dateTimeAttribute} != "0000-00-00 00:00:00" )
      $this->fDataTime = \DateTime::createFromFormat('Y-m-d H:i:s', $model->{$this->dateTimeAttribute});

    $this->fDate = $this->fDataTime->format($this->dateFormat);
    $this->fTime = $this->fDataTime->format($this->timeFormat);
  }

  public function beforeSave($event)
  {
    $model = $event->sender;

    $format = $this->dateFormat;
    $value = $this->fDate;

    if( !empty($this->fTime) )
    {
      $format .= ' '.$this->timeFormat;
      $value .= ' '.$this->fTime;
    }

    $this->fDataTime = \DateTime::createFromFormat($format, $value);
    $model->{$this->dateTimeAttribute} = $this->fDataTime->format('Y-m-d H:i:s');
  }
}