<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.behaviors.SBehavior');
Yii::import('frontend.share.helpers.Utils');

class ProcessBehavior extends SBehavior
{
  public $lock = false;

  public $watchProcess = true;

  public $fileName;

  public $updateByPart = 50;

  protected $itemsCounter;

  protected $totalItemsCount;

  protected $file;

  protected $description;

  public function init()
  {
    parent::init();

    if( empty($this->fileName) )
      $this->fileName = strtolower(Utils::toSnakeCase(get_class($this->owner)));

    $this->file = Yii::getPathOfAlias('frontend.runtime').'/'.$this->fileName.'.status';
  }

  public function onStart($totalItemsCount = null, $description = '')
  {
    $this->itemsCounter = 0;
    $this->totalItemsCount = $totalItemsCount;
    $this->description = $description;
    $this->createReport();
  }

  public function onUpdate($offerId = null)
  {
    $this->itemsCounter++;
    $this->updateReport($offerId);
  }

  public function onFinish()
  {
    $this->endReport();
  }

  protected function createReport()
  {
    if( $this->watchProcess )
    {
      $log = 'Start. Total items '.$this->totalItemsCount;
      if( !is_null($this->totalItemsCount) )
        $log .= ' of '.$this->totalItemsCount;
      if( !empty($this->description) )
        $log .= PHP_EOL.$this->description.PHP_EOL;
      $log .= PHP_EOL.'Date '.date('d.m.Y H:i:s').PHP_EOL;

      $this->saveReport($log);

      @chmod($this->file, 0777);
    }
  }

  protected function updateReport($offerId = null)
  {
    if( $this->watchProcess )
    {
      if( $this->itemsCounter % $this->updateByPart == 0 )
      {
        $log = 'Processing items '.$this->itemsCounter;
        if( !is_null($this->totalItemsCount) )
          $log .= ' of '.$this->totalItemsCount;
        if( !empty($this->description) )
          $log .= PHP_EOL.$this->description.PHP_EOL;
        $log .= PHP_EOL.'Date '.date('d.m.Y H:i:s').PHP_EOL;
        if( !empty($offerId) )
          $log .= 'Offer id = '.$offerId.PHP_EOL;

        $this->saveReport($log);
      }
    }
  }

  protected function endReport()
  {
    if( $this->watchProcess )
    {
      $log = 'The end. Processed items '.$this->itemsCounter;
      if( !is_null($this->totalItemsCount) )
        $log .= ' of '.$this->totalItemsCount.' ';
      if( !empty($this->description) )
        $log .= PHP_EOL.$this->description.PHP_EOL;
      $log .= PHP_EOL.'Date '.date('d.m.Y H:i:s').PHP_EOL;
      $this->saveReport($log);
    }
  }

  protected function saveReport($log)
  {
    $log .= 'Usage memory is '.Yii::app()->format->formatSize(memory_get_usage()).PHP_EOL;
    $log .= 'Peak usage memory is '.Yii::app()->format->formatSize(memory_get_peak_usage()).PHP_EOL;
    $la = sys_getloadavg();
    $log .= 'Load averages: '.sprintf('%.2f,  %.2f,  %.2f', $la[0], $la[1], $la[2]).PHP_EOL;

    file_put_contents($this->file, array($log));
  }
}