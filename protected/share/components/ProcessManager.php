<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.helpers.Utils');

class ProcessManager
{
  public $lock = false;

  public $watchProcess = true;

  public $updateByPart = 50;

  protected $itemsCounter;

  protected $totalItemsCount;

  protected $file;

  protected $description;

  protected $processName;

  /**
   * @var ProcessDataStructure
   */
  protected $structure;

  public function __construct($processName)
  {
    $this->processName = $processName;
    $this->init();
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

  /**
   * @return ProcessDataStructure
   */
  public function getData()
  {
    $this->structure->load($this->file);

    return $this->structure;
  }

  protected function init()
  {
    $this->file = Yii::getPathOfAlias('frontend.runtime').'/'.$this->processName.'.status';
    $this->structure = new ProcessDataStructure();
  }

  protected function createReport()
  {
    if( $this->watchProcess )
    {
      $this->structure->setStartTime(time());
      $this->structure->setStatus(ProcessDataStructure::STATUS_STARTED);
      $this->structure->setTotalItems($this->totalItemsCount);
      $this->structure->setDescription($this->description);
      $this->saveReport();

      @chmod($this->file, 0777);
    }
  }

  protected function updateReport($offerId = null)
  {
    if( $this->watchProcess )
    {
      if( $this->itemsCounter % $this->updateByPart == 0 )
      {
        $this->structure->setStatus(ProcessDataStructure::STATUS_PROCESSING);
        $this->structure->setTotalItems($this->totalItemsCount);
        $this->structure->setDescription($this->description);
        $this->structure->setCurrentItem($this->itemsCounter);
        $this->structure->setCurrentItemId($offerId);
        $this->saveReport();
      }
    }
  }

  protected function endReport()
  {
    if( $this->watchProcess )
    {
      $this->structure->setStatus(ProcessDataStructure::STATUS_FINISHED);
      $this->structure->setTotalItems($this->totalItemsCount);
      $this->structure->setDescription($this->description);
      $this->structure->setCurrentItem($this->itemsCounter);
      $this->saveReport();
    }
  }

  protected function saveReport()
  {
    /*$log .= 'Usage memory is '.Yii::app()->format->formatSize(memory_get_usage()).PHP_EOL;
      $log .= 'Peak usage memory is '.Yii::app()->format->formatSize(memory_get_peak_usage()).PHP_EOL;
      $la = sys_getloadavg();
      $log .= 'Load averages: '.sprintf('%.2f,  %.2f,  %.2f', $la[0], $la[1], $la[2]).PHP_EOL;*/

    file_put_contents($this->file, array($this->structure->toArray()));
  }
}

class ProcessDataStructure
{
  const STATUS_STARTED = 'started';

  const STATUS_PROCESSING = 'processing';

  const STATUS_FINISHED = 'finished';

  protected $totalItems;

  protected $currentItem = 0;

  protected $description;

  protected $startTime;

  protected $updateTime;

  protected $status;

  protected $currentItemId;

  protected $memoryUsage;

  protected $peakMemoryUsage;

  protected $pid;

  /**
   * @return mixed
   */
  public function getCurrentItemId()
  {
    return $this->currentItemId;
  }

  /**
   * @param mixed $currentItemId
   */
  public function setCurrentItemId($currentItemId)
  {
    $this->currentItemId = $currentItemId;
  }

  public function setStatus($status)
  {
    $this->status = $status;
  }

  public function isProcessing()
  {
    return in_array($this->status, [self::STATUS_PROCESSING, self::STATUS_STARTED]);
  }

  public function setTotalItems($totalItems)
  {
    $this->totalItems = $totalItems;
  }

  public function getTotalItems()
  {
    return $this->totalItems;
  }

  /**
   * @return mixed
   */
  public function getCurrentItem()
  {
    return $this->currentItem;
  }

  /**
   * @param mixed $currentItem
   */
  public function setCurrentItem($currentItem)
  {
    $this->currentItem = $currentItem;
  }

  /**
   * @return mixed
   */
  public function getDescription()
  {
    return $this->description;
  }

  /**
   * @param mixed $description
   */
  public function setDescription($description)
  {
    $this->description = $description;
  }

  /**
   * @return mixed
   */
  public function getStartTime()
  {
    return $this->startTime;
  }

  /**
   * @param mixed $startTime
   */
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }

  /**
   * @return mixed
   */
  public function getUpdateTime()
  {
    return $this->updateTime;
  }

  public function getPid()
  {
    return $this->pid;
  }

  public function load($file)
  {
    if( !file_exists($file) )
      return;

    if( $serializedData = file_get_contents($file) )
    {
      $data = unserialize($serializedData);

      $this->totalItems = Arr::get($data, 'totalItems');
      $this->currentItem = Arr::get($data, 'currentItem');
      $this->description = Arr::get($data, 'description');
      $this->startTime = Arr::get($data, 'startTime');
      $this->updateTime = Arr::get($data, 'updateTime');
      $this->status = Arr::get($data, 'status');
      $this->currentItemId = Arr::get($data, 'currentItemId');
      $this->memoryUsage = Arr::get($data, 'memoryUsage');
      $this->peakMemoryUsage = Arr::get($data, 'peakMemoryUsage');
      $this->pid = Arr::get($data, 'pid');
    }
  }

  public function getMemoryUsage()
  {
    return $this->memoryUsage;
  }

  public function getPeakMemoryUsage()
  {
    return $this->peakMemoryUsage;
  }

  public function toArray()
  {
    return serialize([
      'status' => $this->status,
      'currentItem' => $this->currentItem,
      'totalItems' => $this->totalItems,
      'description' => $this->description,
      'startTime' => $this->startTime,
      'updateTime' => time(),
      'currentItemId' => $this->currentItemId,
      'memoryUsage' => Yii::app()->format->formatSize(memory_get_usage()),
      'peakMemoryUsage' => Yii::app()->format->formatSize(memory_get_peak_usage()),
      'pid' => posix_getpid()
    ]);
  }
}