<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('ext.cackle.models.*');
Yii::import('ext.cackle.components.api.*');
abstract class AbstractCackleExport
{
  protected $delayInSeconds = 5;

  /**
   * @var FileLogManager
   */
  protected $logger;

  protected $data;

  /**
   * @var CackleApi3 $api
   */
  protected $api;

  public function __construct(FileLogManager $logger, $delayInSeconds = 5)
  {
    $this->api = new CackleApi3();
    $this->logger = $logger;
    $this->delayInSeconds = $delayInSeconds;
  }

  /**
   * @param CackleReview[]|CackleComment[] $modelList
   */
  public function export(array $modelList)
  {
    try
    {
      $this->prepare($modelList);
      $this->doExport();
    }
    catch(Exception $e)
    {
      $this->logger->error($e->getMessage());
    }
  }

  /**
   * @param CackleReview[]|CackleComment[] $modelList
   */
  protected function prepare($modelList)
  {
    foreach($modelList as $model)
    {
      $this->collect($model);
    }
  }

  /**
   * @param CackleReview|CackleComment $model
   */
  protected function collect($model)
  {
    $this->setChanel($model);
    $this->setData($model);
  }

  /**
   * @param CackleReview|CackleComment $model
   */
  abstract protected function setData($model);

  abstract protected function exportChannel($channelData);

  protected function doExport()
  {
    foreach($this->data as $channel => $item)
    {
      $this->exportChannel($item);
      $this->logger->log('Данные канала '.$channel.' успешно отправлены');
      sleep($this->delayInSeconds);
    }
  }

  /**
   * @param CackleReview|CackleComment $model
   */
  protected function setChanel($model)
  {
    if( isset($this->data[$model->channel]) )
      return;

    $this->data[$model->channel] = [
      'chan' => $model->channel,
      'url' => $model->url,
      'title' => '',
    ];
  }

  /**
   * @param CackleReview|CackleComment $model
   * @param $data
   */
  protected function setUser($model, &$data)
  {
    if( isset($model->userId) ) // Зарегистринованный пользователь (на будующее)
    {
      $data['user'] = [
        'id' => '',
        'name' => $model->author,
        'email' => $model->email,
        'avatar' => $model->avatar
      ];
    }
    else
    {
      $data['name'] = $model->author;
      $data['email'] = $model->email;
    }
  }

  protected function getConvertedTime($date)
  {
    return round(DateTime::createFromFormat('Y-m-d H:i:s', $date)->getTimestamp() * 1000);
  }

  protected function clearContent($string)
  {
    $string = ViewHelper::brToEndLine($string);
    $string = strip_tags($string);

    return $string;
  }
}