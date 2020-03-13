<?php
namespace argilla\core\image\imageMaker\command;

use argilla\core\command\ICommand;
use argilla\core\command\AbstractCommand;
use Yii, UploadHelper;

Yii::import('share.helpers.UploadHelper');

class CancelFileNameReservation extends AbstractCommand implements ICommand
{
  private $path;

  private $fileName;

  public function __construct($path, $fileName)
  {
    $this->path = $path;
    $this->fileName = $fileName;
  }

  public function execute()
  {
    UploadHelper::cancelReservation($this->path, $this->fileName);
  }
}