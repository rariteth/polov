<?php
namespace backend\components\alert;

use DateTime;

class AlertDto
{
  /** @var integer */
  public $id;

  /** @var string */
  public $type;

  /** @var string */
  public $message;

  /** @var string */
  public $details;

  /** @var DateTime */
  public $createAt;

  /** @var integer */
  public $visible;
}